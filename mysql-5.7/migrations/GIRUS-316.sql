
CREATE TABLE ord_service (
 ord integer primary key,
 ctime datetime not null,
 data text not null,
 FOREIGN KEY (ord) REFERENCES ord(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;