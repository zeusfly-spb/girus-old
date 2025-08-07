-- +goose Up

CREATE TABLE seodata (
    id integer PRIMARY KEY,
    -- тип страницы: tour/excursion/static/filter etc.
    -- не enum - потому что будем добавлять еще варианты
     type tinytext not null,
     title text not null,
     description  text not null,
     header text not null
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

insert into id(name, value) values('seodata', 1);


-- +goose Down
-- SQL in this section is executed when the migration is rolled back.
select 1;
