set names utf8;

CREATE TABLE `section` (
  `id` int(11) NOT NULL,
  `name_ru` varchar(256) NOT NULL,
  `name` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name_ru`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO section (id, name_ru, name) VALUES
(1, 'События', '{"ru":"События"}');

INSERT INTO section (id, name_ru, name) VALUES
(2, 'Partners', '{"ru":"Partners"}');

insert into id values('section', 3);

ALTER TABLE cms add column section integer not null;
UPDATE cms set section = 1;

ALTER TABLE cms ADD CONSTRAINT fk_section  FOREIGN KEY (section) REFERENCES section (id);

INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-cost', 'ru', 'Стоимость', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-from', 'ru', 'от', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-cancel', 'ru', 'Отменить', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-select', 'ru', 'Выбрать', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-buyatrip', 'ru', 'Купить путешествие', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-tourcost', 'ru', 'Стоимость вашего тура', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-perperson', 'ru', 'за чел', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-otherdates', 'ru', 'Другие даты', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-accommodation', 'ru', 'Проживание', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-perpersonlong', 'ru', 'за человека', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-selectandbook', 'ru', 'Выбрать размещение и забронировать', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-closesttourdate', 'ru', 'Ближайшая дата тура', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-discardselection', 'ru', 'Отменить выбор', 1, now());

INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-buyexcursion', 'ru', 'Купить экскурсию', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-othertime', 'ru', 'Другое время', 1, now());
INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-needhelpintoursearch', 'ru', 'Нужна помощь в подборе тура?', 1, now());

INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('search-form-bitton-ready', 'ru', 'Готово', 1, now());

INSERT INTO txt(id, lang, txt, muser, mtime) VALUES ('orderform-partnerprice', 'ru', 'Стоимость тура для клиентов', 1, now());
