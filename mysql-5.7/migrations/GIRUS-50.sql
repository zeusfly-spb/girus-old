set names utf8;
delete from id where name='partcount';
drop table if exists partcount;

CREATE TABLE `partcount` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

set @id=0;
INSERT INTO partcount (id, name) VALUES
(@id:=@id+1, 'Индивидуальные'),
(@id:=@id+1, 'Групповые'),
(@id:=@id+1, 'Мини-группы');
insert into id values('partcount', @id);

delete from id where name='acmd';
drop table if exists acmd;

CREATE TABLE `acmd` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

set @id=0;
INSERT INTO acmd (id, name) VALUES
(@id:=@id+1, 'Гостиницы, отели'),
(@id:=@id+1, 'База отдыха, турбаза, гостевой дом'),
(@id:=@id+1, 'Палатка'),
(@id:=@id+1, 'Каюта'),
(@id:=@id+1, 'Без проживания');
insert into id values('acmd', @id);

delete from id where name='difficulty';
drop table if exists difficulty;

CREATE TABLE `difficulty` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

set @id=0;
INSERT INTO difficulty (id, name) VALUES
(@id:=@id+1, 'Базовый (без физ.нагрузки)'),
(@id:=@id+1, 'Средний'),
(@id:=@id+1, 'Продвинутый'),
(@id:=@id+1, 'Сложный');
insert into id values('difficulty', @id);

delete from id where name='collection';
drop table if exists collection;

CREATE TABLE `collection` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

set @id=0;
INSERT INTO collection (id, name) VALUES
(@id:=@id+1, 'Новый год и Рождество'),
(@id:=@id+1, 'Майские праздники'),
(@id:=@id+1, 'Ноябрьские праздники'),
(@id:=@id+1, '8 марта'),
(@id:=@id+1, '23 февраля'),
(@id:=@id+1, 'Пасха'),
(@id:=@id+1, 'Июньские праздники'),
(@id:=@id+1, 'Масленица'),
(@id:=@id+1, '14 февраля'),
(@id:=@id+1, 'Охота и рыбалка'),
(@id:=@id+1, 'Усадьбы, замки, дворцы'),
(@id:=@id+1, 'Авторские туры'),
(@id:=@id+1, 'Музеи и искусство');
insert into id values('collection', @id);

delete from id where name='category';
drop table if exists category;

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `service_type` enum('tour', 'excursion') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_service_type` (`name`, `service_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

set @id=0;
INSERT INTO category (id, name, service_type) VALUES
(@id:=@id+1, 'Экскурсионные туры', 'tour'),
(@id:=@id+1, 'Активные туры', 'tour'),
(@id:=@id+1, 'Пляжный отдых', 'tour'),
(@id:=@id+1, 'Гастрономические туры', 'tour'),
(@id:=@id+1, 'Джип-туры', 'tour'),
(@id:=@id+1, 'Ж/д туры', 'tour'),
(@id:=@id+1, 'Фототуры', 'tour'),
(@id:=@id+1, 'Паломнические туры', 'tour'),
(@id:=@id+1, 'Экотуры', 'tour'),
(@id:=@id+1, 'Лечебные туры', 'tour'),
(@id:=@id+1, 'Обзорные экскурсии', 'excursion'),
(@id:=@id+1, 'Ночные экскурсии', 'excursion'),
(@id:=@id+1, 'Экскурсии для школьников', 'excursion'),
(@id:=@id+1, 'Экскурсии на предприятия', 'excursion'),
(@id:=@id+1, 'Экскурсии в пещеры', 'excursion'),
(@id:=@id+1, 'Экскурсии по крышам', 'excursion'),
(@id:=@id+1, 'Пешеходные экскурсии', 'excursion'),
(@id:=@id+1, 'Автобусные экскурсии', 'excursion'),
(@id:=@id+1, 'Водные экскурсии', 'excursion'),
(@id:=@id+1, 'Научно-познавательные экскурсии', 'excursion'),
(@id:=@id+1, 'Авторские экскурсии', 'excursion'),
(@id:=@id+1, 'Посещение музеев', 'excursion');
insert into id values('category', @id);

delete from id where name='tematics';
drop table if exists tematics;

CREATE TABLE `tematics` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `service_type` set('tour', 'excursion') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_service_type` (`name`, `service_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

set @id=0;
INSERT INTO tematics (id, name, service_type) VALUES
(@id:=@id+1, 'Походы', 'tour'),
(@id:=@id+1, 'Туры в горы', 'tour'),
(@id:=@id+1, 'Экстремальные туры', 'tour'),
(@id:=@id+1, 'Охота и рыбалка', 'tour'),
(@id:=@id+1, 'Йога- и фитнес-туры', 'tour'),
(@id:=@id+1, 'Романтические туры', 'tour,excursion'),
(@id:=@id+1, 'Свадебные туры', 'tour,excursion'),
(@id:=@id+1, 'Авторские туры', 'tour,excursion'),
(@id:=@id+1, 'Молодежные туры', 'tour'),
(@id:=@id+1, 'Мото туры', 'tour'),
(@id:=@id+1, 'Конные туры', 'tour'),
(@id:=@id+1, 'Сплавы', 'tour'),
(@id:=@id+1, 'Треккинг', 'tour'),
(@id:=@id+1, 'Яхтинг', 'tour'),
(@id:=@id+1, 'Велотуры', 'tour'),
(@id:=@id+1, 'Горнолыжные туры', 'tour'),
(@id:=@id+1, 'Исторические и военные туры', 'excursion'),
(@id:=@id+1, 'Агротуры', 'excursion'),
(@id:=@id+1, 'Шопинг-туры', 'excursion'),
(@id:=@id+1, 'Музеи и искусство', 'excursion'),
(@id:=@id+1, 'Народные гулянья', 'excursion'),
(@id:=@id+1, 'Фольклорные праздники', 'excursion'),
(@id:=@id+1, 'Исторические реконструкции', 'excursion'),
(@id:=@id+1, 'Спортивные мероприятия', 'excursion');
insert into id values('tematics', @id);
