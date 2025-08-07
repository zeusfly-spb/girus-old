-- +goose Up

alter table seodata modify `type` varchar(256) not null;

ALTER TABLE seodata add column `link` varchar(256) default null;
ALTER TABLE seodata add column `text_1` text not null;
ALTER TABLE seodata add column `text_2` text not null;

ALTER TABLE seodata add column `quarter` integer not null default 0;
ALTER TABLE seodata add column `month` integer not null default 0;
ALTER TABLE seodata add column `target` integer not null default 0;
ALTER TABLE seodata add column `collection` integer not null default 0;
ALTER TABLE seodata add column `category` integer not null default 0;
ALTER TABLE seodata add column `tematics` integer not null default 0;
ALTER TABLE seodata add column `transfer` integer not null default 0;
ALTER TABLE seodata add column `partcount` integer not null default 0;
ALTER TABLE seodata add column `acmd` integer not null default 0;
ALTER TABLE seodata add column `difficulty` integer not null default 0;
ALTER TABLE seodata add column `sight` integer not null default 0;

create unique index uniq_props on seodata (
    quarter, month, target, collection, category,
    tematics, transfer, partcount, acmd, difficulty, sight,
    type
);

create unique index uniq_links on seodata (
    link, type
);

-- +goose Down
select 1;
