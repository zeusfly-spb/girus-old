-- +goose Up
alter table target add column name_prep text not null default '';
alter table target add column name_acc text not null default '';
alter table town add column name_prep text not null default '';
alter table town add column name_acc text not null default '';

-- +goose Down
alter table target drop column name_prep;
alter table target drop column name_acc;
alter table town drop column name_prep;
alter table town drop column name_acc;
