
CREATE TABLE seosearch (
 id integer PRIMARY KEY,
 type enum('tour','excursion') NOT NULL,
 link varchar(256) NOT NULL,
 filter varchar(512) NOT NULL,
 title text not null,
 description  text not null,
 header text not null,
 text1 text not null,
 text2 text not null,
 UNIQUE(type, filter),
 UNIQUE(type, link)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

insert into id(name, value)values('seosearch', 1);
