set names utf8;

# работы по оптимимзации поиска

# таблица с техническими данными  - настройки, метки времени, кеши
CREATE TABLE config(
  name varchar(64) NOT NULL,
  value text DEFAULT NULL,
  mtime datetime NOT NULL,
  PRIMARY KEY (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


# проживание -> размещение
insert ignore into acmd values(6, 'Санатории и дома отдыха','{"ru":"Санатории и дома отдыха"}'); 

ALTER TABLE star ADD column acmd integer default null;
update star set  acmd = 1 where id in (1,2,3,4,5,7);
update star set  acmd = 2 where id in (10,11,12,13,14,19);
update star set  acmd = 3 where id in (6, 16);
update star set  acmd = 4 where id in (15, 17, 18);
update star set  acmd = 6 where id in (8, 9, 20);
ALTER TABLE star change acmd acmd integer not null;
ALTER TABLE star ADD CONSTRAINT fk_acmd  FOREIGN KEY (acmd) REFERENCES acmd (id);

INSERT ignore INTO txt (id, lang, txt, mtime, muser)
VALUES ('calndar-seasons', 'ru', 'зима весна лето осень', now(), 1),
       ('my-services-form-categorytematic', 'ru', 'Категория, тематика', now(), 0),
       ('my-services-form-difficulty', 'ru', 'Сложность тура', now(), 0),
       ('search-result-sort-date', 'ru', 'Дате', now(), 0),
       ('search-result-sort-label', 'ru', 'Сортировать по', now(), 0),
       ('search-result-sort-priceasc', 'ru', 'Дешевле', now(), 0),
       ('search-result-sort-pricedesc', 'ru', 'Дороже', now(), 0),
       ('search-result-sort-size', 'ru', 'Показать на странице', now(), 0);

INSERT ignore INTO txt (id, lang, txt, mtime, muser)
VALUES ('my-services-form-partcount', 'ru', 'Количество участников', now(), 1),
       ('tour-transfer-header', 'ru', 'Проезд к месту начала тура', now(), 1),
       ('my-services-form-headers-header5', 'ru', 'Цены, квоты и даты', '2020-12-14 12:40:57', 1),
       ('my-services-form-collections', 'ru', 'Коллекции', now(), 1),
       ('tour-transfer-included', 'ru', 'Входит в стоимость тура', now(), 1),
       ('tour-transfer-self', 'ru', 'Самостоятельный', now(), 1);

alter table service add name text null after type;
INSERT ignore INTO txt (id, lang, txt, mtime, muser)
VALUES ('my-services-form-name', 'ru', 'Название', now(), 1);