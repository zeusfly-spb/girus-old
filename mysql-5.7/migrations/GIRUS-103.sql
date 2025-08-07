CREATE TABLE `hotel`
(
    `id`   INT    NOT NULL     comment 'инкремент из таблицы id (where name=\'tour\')',
    `tour` INT    NOT NULL     comment 'ссылка на тур',
    `food` INT    DEFAULT NULL comment 'данные из tour.food',
    `star` INT    DEFAULT NULL comment 'данные из tour.star',
    `name` TEXT   DEFAULT NULL comment 'данные из tour.hotel_name',
    `info` TEXT   DEFAULT NULL comment 'данные из tour.hotel_info',
    PRIMARY KEY (`id`),
    UNIQUE INDEX idx_tour (tour),
    FOREIGN KEY (`tour`) REFERENCES `tour` (`service`),
    FOREIGN KEY (`food`) REFERENCES `food` (`id`),
    FOREIGN KEY (`star`) REFERENCES `star` (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8;

# правим ёмкость полей, ведь в tinytext только 255 байт влезает, а у нас тут мультиязык.
ALTER TABLE activity MODIFY name TEXT NOT NULL;
ALTER TABLE food MODIFY name TEXT NOT NULL;
ALTER TABLE partcount MODIFY name TEXT NOT NULL;
ALTER TABLE acmd MODIFY name TEXT NOT NULL;
ALTER TABLE difficulty MODIFY name TEXT NOT NULL;
ALTER TABLE collection MODIFY name TEXT NOT NULL;
ALTER TABLE category MODIFY name TEXT NOT NULL;
ALTER TABLE tematics MODIFY name TEXT NOT NULL;
ALTER TABLE star MODIFY name TEXT NOT NULL;

# перенос данных из туров в отели
DROP PROCEDURE IF EXISTS hotelFromTour;
DELIMITER XXX
CREATE PROCEDURE hotelFromTour()
BEGIN
    DECLARE finished TINYINT DEFAULT 0;
    DECLARE v_id BIGINT;
    DECLARE v_service, v_food, v_star INTEGER;
    DECLARE v_hotel_name TEXT CHARSET utf8;
    DECLARE v_hotel_info TEXT CHARSET utf8;

    DEClARE curTour CURSOR FOR
        SELECT service, food, star, hotel_name, hotel_info FROM tour WHERE type = 'tour';
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

    SELECT value INTO v_id FROM id WHERE name = 'hotel';
    IF v_id IS NULL THEN
        SET v_id = 0;
        INSERT INTO id (name, value) VALUES ('hotel', v_id);
        SET finished = 0;
    END IF;

    OPEN curTour;

    moveHotel:
    LOOP
        FETCH FROM curTour INTO v_service, v_food, v_star, v_hotel_name, v_hotel_info;
        IF finished = 1 THEN LEAVE moveHotel; END IF;

        SELECT value INTO v_id FROM id WHERE name = 'hotel';
        SET v_id = v_id + 1;
        UPDATE id SET value = v_id WHERE name = 'hotel';

        SET v_hotel_name = replace(json_object('ru', v_hotel_name), '": "', '":"');
        SET v_hotel_info = replace(json_object('ru', v_hotel_info), '": "', '":"');

        INSERT IGNORE INTO hotel (`id`, `tour`, `food`, `star`, `name`, `info`)
            VALUES (v_id, v_service, v_food, v_star, v_hotel_name, v_hotel_info);
        UPDATE tour SET hotel_name = null, hotel_info = null, star = null WHERE service = v_service;

    END LOOP moveHotel;
    CLOSE curTour;

END XXX
DELIMITER ;

CALL hotelFromTour();

DROP PROCEDURE hotelFromTour;

ALTER TABLE tour MODIFY COLUMN food INT DEFAULT NULL;

INSERT INTO txt (id, lang, txt, mtime, muser) VALUES ('my-services-form-headers-header4', 'ru', 'Отель', now(), 1);


###################################################
#
#      переезд service -> offer
#
###################################################

CREATE TABLE offer (
  id int(11) NOT NULL,
  service int(11) NOT NULL,
  type enum('tour','excursion','guide','translator') NOT NULL,
  hotel int(11) DEFAULT NULL,
  ctime datetime NOT NULL,
  mtime datetime NOT NULL,
  quota int(11) NOT NULL,
  quota1 int(11) NOT NULL DEFAULT '0',
  quota2 int(11) NOT NULL DEFAULT '0',
  prices text,
  prices_partner text,
  price int(11) NOT NULL,
  price_partner int(11) DEFAULT NULL,
  stop_date date DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE(id, service),
  FOREIGN KEY (service, type) REFERENCES service (id, type),
  FOREIGN KEY (service, hotel) REFERENCES hotel(tour, id),
  CHECK((type = 'tour') = (hotel is not null))
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE offer_date (
  offer int(11) NOT NULL,
  service int(11) NOT NULL,
  date date NOT NULL,
  stock int(11) NOT NULL,
  stock1 int(11) NOT NULL DEFAULT '0',
  stock2 int(11) NOT NULL DEFAULT '0',
  qty int(11) NOT NULL,
  qty1 int(11) NOT NULL DEFAULT '0',
  qty2 int(11) NOT NULL DEFAULT '0',
  xdate date DEFAULT NULL,
  PRIMARY KEY (offer,date),
  FOREIGN KEY (offer, service) REFERENCES offer (id, service)
) ENGINE=InnoDB DEFAULT CHARSET=utf8; 




insert into offer 
(id, service, type, hotel, ctime, mtime, stop_date, quota, quota1, quota2, prices, prices_partner, price, price_partner)
select s.id, s.id, type, h.id, ctime, mtime, stop_date, quota, quota1, quota2, prices, prices_partner, price, price_partner
from service s left join hotel h on s.id = h.tour; 

insert into offer_date
(offer,service,date,stock,stock1,stock2,qty,qty1,qty2,xdate)
select service, service,date,stock,stock1,stock2,qty,qty1,qty2,xdate
from service_date;



update offer_date d, service s 
set d.xdate = date_sub(d.date, INTERVAL s.stop_days DAY)
where d.service = s.id;




update offer o, (
    select offer, max(xdate) as xdate 
    from offer_date 
    group by offer 
) d 
set o.stop_date = d.xdate
where o.id = d.offer;



update service, (
    select service, max(stop_date) as stop_date, 
    min(price) as price, min(price_partner) as price_partner
    from offer group by service
) o 
set service.price = o.price,
service.stop_date = o.stop_date,
service.price_partner = o.price_partner 
where service.id = o.service;


###################################################
#
#     переход к множеству отелей и оферов тура
#
###################################################


# теперь у тура много отелей, удаляем у отелей уникаолтный индекс
# предварительно создаем обычный индекс, он необходим для внешнихъ ключей 
create index idx_tour2 on hotel(tour);
alter table hotel drop index `idx_tour`;

# свой инкремент для оферов
insert into id(name, value) select 'offer', max(id)+1 from offer;

# в заказ добавляем поле офера
alter table ord add offer integer default null after user;

update ord set offer=service where offer is null;

