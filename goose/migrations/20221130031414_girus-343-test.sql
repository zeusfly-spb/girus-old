-- +goose Up
CREATE TABLE migration_test (
    id integer PRIMARY KEY,
    type tinytext not null
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- +goose Down
DROP TABLE migration_test;
