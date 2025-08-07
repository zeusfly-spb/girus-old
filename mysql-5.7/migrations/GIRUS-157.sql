
alter table offer add off integer not null after type;
alter table offer add lang integer not null after off;
update offer set off = id, lang = (select id from lang where code = 'RU');

alter table town change name name_ru varchar(256) NOT NULL;
alter table town add name text NOT NULL after name_ru;
update town set name = JSON_OBJECT('ru', name_ru);


alter table country change name name_ru varchar(256) NOT NULL;
alter table country add name text NOT NULL after name_ru;
update country set name = JSON_OBJECT('ru', name_ru);


alter table lang change name name_ru varchar(256) NOT NULL;
alter table lang add name text NOT NULL after name_ru;
update lang set name = JSON_OBJECT('ru', name_ru);
	

alter table target change name name_ru varchar(256) NOT NULL;
alter table target add name text NOT NULL after name_ru;
update target set name = JSON_OBJECT('ru', name_ru);


alter table sight change name name_ru varchar(256) NOT NULL;
alter table sight add name text NOT NULL after name_ru;
update sight set name = JSON_OBJECT('ru', name_ru);

	
alter table ord add lang integer not null default 1 after offer;