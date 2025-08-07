# превращение справочников в json для переводов на разные языки
# Категории туров
alter table activity add column name_tmp tinytext;
update activity set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name on activity;
alter table activity change name name_ru varchar(256) not null;
alter table activity change name_tmp name tinytext not null;
create unique index name on activity (name_ru);

# food
alter table food add column name_tmp tinytext;
update food set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name on food;
alter table food change name name_ru varchar(256) not null;
alter table food change name_tmp name tinytext not null;
create unique index name on food (name_ru);

# partcount
alter table partcount add column name_tmp tinytext;
update partcount set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name on partcount;
alter table partcount change name name_ru varchar(256) not null;
alter table partcount change name_tmp name tinytext not null;
create unique index name on partcount (name_ru);

# acmd
alter table acmd add column name_tmp tinytext;
update acmd set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name on acmd;
alter table acmd change name name_ru varchar(256) not null;
alter table acmd change name_tmp name tinytext not null;
create unique index name on acmd (name_ru);

# difficulty
alter table difficulty add column name_tmp tinytext;
update difficulty set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name on difficulty;
alter table difficulty change name name_ru varchar(256) not null;
alter table difficulty change name_tmp name tinytext not null;
create unique index name on difficulty (name_ru);

# collection
alter table collection add column name_tmp tinytext;
update collection set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name on collection;
alter table collection change name name_ru varchar(256) not null;
alter table collection change name_tmp name tinytext not null;
create unique index name on collection (name_ru);

# category
alter table category add column name_tmp tinytext;
update category set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name_service_type on category;
alter table category change name name_ru varchar(256) not null;
alter table category change name_tmp name tinytext not null;
create unique index name_service_type on category (name_ru, service_type);

# tematics
alter table tematics add column name_tmp tinytext;
update tematics set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name_service_type on tematics;
alter table tematics change name name_ru varchar(256) not null;
alter table tematics change name_tmp name tinytext not null;
create unique index name_service_type on tematics (name_ru, service_type);

# star
alter table star add column name_tmp tinytext;
update star set name_tmp=replace(json_object('ru', name), '": "', '":"');
drop index name on star;
alter table star change name name_ru varchar(256) not null;
alter table star change name_tmp name tinytext not null;
create unique index name on star (name_ru);
