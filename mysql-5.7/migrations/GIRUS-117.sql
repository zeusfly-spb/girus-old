set names utf8;

# исправляем tematics
# Экскурсионный тур - это тоже ТУР, это не экскурсия! 
# переделываем tematics.service_type, чтобы указывала это тематика туров или экскурсий
# добавляем связь категория-тематика  мнрогие ко многим

ALTER TABLE tematics change service_type tmp set('tour', 'excursion') NOT NULL;
ALTER TABLE tematics add service_type enum('tour', 'excursion') NOT NULL default 'tour' after id;

# таблица связей категория - тематика N:N

CREATE INDEX idx_category_type ON category(id, service_type);
CREATE INDEX idx_tematics_type ON tematics(id, service_type);

CREATE TABLE category_tematics(
  category int(11) NOT NULL,
  tematics int(11) NOT NULL,
  service_type enum('tour','excursion') NOT NULL,
  PRIMARY KEY (category, tematics),
  FOREIGN KEY (category, service_type) REFERENCES category (id, service_type),
  FOREIGN KEY (tematics, service_type) REFERENCES tematics (id, service_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


# 1	Экскурсионные туры
insert into category_tematics(category, tematics, service_type)
select 1, id, 'tour' from tematics where tmp like '%excursion%';

# 2	Активные туры
insert into category_tematics(category, tematics, service_type)
select 2, id, 'tour' from tematics where tmp like '%tour%';

# теперь поле tmp можно удалить
ALTER TABLE tematics drop tmp;


# в талиу partcount добавляем признак,
# к какому типу услуг применяется каждый вариант
# индивидуальный/групповой - применяется везде
# мини-группы только для туров

ALTER TABLE partcount add service_type set('tour', 'excursion') NOT NULL;

update partcount SET  service_type = 'tour,excursion';
update partcount SET  service_type = 'tour' where id=3;


CREATE INDEX idx_partcount_type ON partcount(id, service_type);

ALTER TABLE tour add partcount integer DEFAULT NULL;

ALTER TABLE tour ADD FOREIGN KEY (partcount) REFERENCES partcount(id);



ALTER TABLE tour ADD collections varchar(256) DEFAULT '[]';

CREATE TABLE `tour_collection` (
  `tour` int(11) NOT NULL,
  `collection` int(11) NOT NULL,
  `sort` int(11) NOT NULL,
  PRIMARY KEY (`tour`,`collection`),
  FOREIGN KEY (`tour`) REFERENCES `tour` (`service`),
  FOREIGN KEY (`collection`) REFERENCES `collection` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE tour ADD transfer boolean DEFAULT NULL;


##################################
#
#  категории и тематики
#
##################################


ALTER TABLE category_tematics ADD CONSTRAINT UNIQUE (category, tematics, service_type);


CREATE TABLE tour_category (
  tour int(11) NOT NULL,
  service_type  enum('tour','excursion') NOT NULL,
  category int(11) NOT NULL,
  sort int(11) NOT NULL,
  PRIMARY KEY (tour,category),
  FOREIGN KEY (tour, service_type) REFERENCES tour (service, type),
  FOREIGN KEY (category, service_type) REFERENCES category (id, service_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `tour_tematics` (
  tour int(11) NOT NULL,
  service_type  enum('tour','excursion') NOT NULL,
  category int(11) NOT NULL,
  tematics int(11) NOT NULL,
  sort int(11) NOT NULL,
  PRIMARY KEY (tour, category, tematics),
  FOREIGN KEY (tour, service_type)
    REFERENCES tour (service, type),
  FOREIGN KEY (category, tematics, service_type)
    REFERENCES category_tematics (category, tematics, service_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


ALTER TABLE tour add difficulty integer DEFAULT NULL;
ALTER TABLE tour ADD FOREIGN KEY (difficulty) REFERENCES difficulty(id);

ALTER TABLE tour ADD categories varchar(256) DEFAULT '[]';
ALTER TABLE tour ADD tematics varchar(256) DEFAULT '[]';

#
# GIRUS-115
# преобразование старых "автивностей" в новые "категории" и "тематики"
# обрабатываем услуги, у котроых не были проставлены новые категории и тематики
# создает несоклько табюлиц, временно оставляем, на всякий случай
#

CREATE TABLE a2ct (
                      type enum('tour','excursion') NOT NULL,
                      aid integer NOT NULL,
                      cid integer NOT NULL,
                      tid integer DEFAULT NULL,
                      PRIMARY KEY (aid, type),
                      FOREIGN KEY (aid) REFERENCES activity(id),
                      FOREIGN KEY (cid, type) REFERENCES category(id, service_type),
                      FOREIGN KEY (cid, tid, type) REFERENCES category_tematics(category,tematics, service_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


insert into a2ct (type, aid, cid, tid) values
('tour', 8, 2, 15),
('tour', 3, 2, 3),
('tour', 23, 2, 16),
('tour', 25, 2, 10),
('tour', 19, 2, 12),
('tour', 9, 2, 11),
('tour', 10, 2, 13),
('tour', 1, 2, 12),
('tour', 5, 2, 2),
('tour', 6, 2, 13),
('tour', 20, 2, 14),
('tour', 17, 1, NULL),
('tour', 16, 9, NULL),
('tour', 15, 9, NULL),
('tour', 18, 8, NULL),
('tour', 11, 10, NULL),
('tour', 2, 5, NULL),
('tour', 24, 9, NULL),
('tour', 14, 4, NULL),
('excursion', 12, 18, null),
('excursion', 22, 20, null),
('excursion', 7, 17, null),
('excursion', 4, 15, null),
('excursion', 13, 19, null);

# новые категории туров со старыми активностями

create table a2c as select distinct ta.tour as id, t.type, a2ct.cid
                    from tour_activity ta inner join tour t on ta.tour =  t.service
                                          inner join a2ct on t.type = a2ct.type and ta.activity = a2ct.aid
                    where not t.service in (select tour from tour_category);

# новые тематикаи туров со старыми активностями
create table a2t as select distinct ta.tour as id, t.type, a2ct.cid, a2ct.tid
                    from tour_activity ta inner join tour t on ta.tour =  t.service
                                          inner join a2ct on t.type = a2ct.type and ta.activity = a2ct.aid
                    where not t.service in (select tour from tour_category) and not a2ct.tid is null;


# вставка новых категорий
insert into tour_category(tour, service_type, category, sort)
select id, type, cid, 1 from a2c;

# вставка новых тематик
insert into tour_tematics(tour, service_type, category, tematics, sort)
select id, type, cid,tid, 1 from a2t;

# обновление json поля tour.categories

update tour, (
    select id, CONCAT('["', GROUP_CONCAT(distinct cid order by cid separator '","'), '"]') as cids
    from a2c group by id
) q
set tour.categories = q.cids where tour.service = q.id;

# обновление json поля tour.categories

update tour, (
    select id, CONCAT('[', GROUP_CONCAT(ct separator ','), ']') as tids
    from (select id, CONCAT('"', cid, '_', tid, '"') as ct from a2t) z group by id
) q  set tour.tematics = q.tids where tour.service = q.id;


# Новогодние каникулы (код старой категории 21)
# это не категория, это коллекция Новый год и Рождество (код коллекции 1)

create table a2l as select ta.tour as id
                    from tour_activity ta inner join tour t
                                                     on ta.tour = t.service  and ta.activity = 21 and t.type  = 'tour'
                    where not t.service in (select tour from tour_collection);

insert into tour_collection(tour, collection, sort) select id, 1, 1 from a2l;

update tour set collections = '["1"]' where service in (select id from a2l);
