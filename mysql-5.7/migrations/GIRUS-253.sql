
alter table collection add `top` tinyint(1) NOT NULL DEFAULT 0;
alter table collection add img varchar(16) DEFAULT NULL;
alter table collection add link varchar(256) NOT NULL;
-- запустить /admin/test 


select translit(name_ru), name_ru from collection;