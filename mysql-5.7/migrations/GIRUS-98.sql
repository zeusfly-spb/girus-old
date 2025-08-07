# чистка дампа
delete from pay where ord in (select id from ord where status not in ('completed', 'canceled'));
delete from ord_msg where ord in (select id from ord where status not in ('completed', 'canceled'));
delete from ord where status not in ('completed', 'canceled');

# зачистка юзерской почты, чтобы случайно письмо не ушло
update user set email=concat('del_', email, '._del') where email not in ('novikov.evgeny@gmail.com', 'a.kas@mail.ru', 'konsoft1@gmail.com');

# добавляем юзеров и админа для разработчика

set @authsalt='ahXahH!ue8oegie2.#Thailahv2te%quaiQuahjeo8x-eipha@@3Zahxoi9!FahGhier';
select @id:=`value`+1 from id where name='user';
INSERT INTO user (id, type, email, salt, passwd, ctime, ltime, mtime, ecount,
                             status, name, phone, msg_user,
                             msg_admin, msg_total, ord_count)
VALUES (@id, 'seller', 'test@localhost.ru',
        @salt := md5(now()),
        md5(concat('123', @authsalt, @salt)),
        now(), now(), now(), 0, 1, 'develop-seller', '111111111111', 0, 0, 0, 0);
update id set `value`=@id where name='user';
INSERT INTO seller (id, inn, orgname)
VALUES (@id, '1234512345', 'develop seller');

select @id:=`value`+1 from id where name='user';
INSERT INTO user (id, type, email, salt, passwd, ctime, ltime, mtime, ecount,
                             status, name, phone, msg_user,
                             msg_admin, msg_total, ord_count)
VALUES (@id, 'partner', 'test@localhost.ru',
        @salt := md5(now()),
        md5(concat('123', @authsalt, @salt)),
        now(), now(), now(), 0, 1, 'develop-partner', '111111111111', 0, 0, 0, 0);
update id set `value`=@id where name='user';
INSERT INTO partner (id, inn, orgname, code)
VALUES (@id, '1234512345', 'develop partner', RAND()*(999999-100000)+100000);

select @id:=`value`+1 from id where name='user';
INSERT INTO user (id, type, email, salt, passwd, ctime, ltime, mtime, ecount,
                             status, name, phone, msg_user,
                             msg_admin, msg_total, ord_count)
VALUES (@id, 'client', 'test@localhost.ru',
        @salt := md5(now()),
        md5(concat('123', @authsalt, @salt)),
        now(), now(), now(), 0, 1, 'develop-client', '111111111111', 0, 0, 0, 0);
update id set `value`=@id where name='user';

select @id:=`value`+1 from id where name='admin';
INSERT INTO admin (id, login, salt, passwd, passwdstart, ctime, ltime, mtime,
                              ecount, status, role, name)
VALUES (@id, 'admin',
        @salt := md5(now()),
        md5(concat('123qwe', @authsalt, @salt)),
        null, now(), now(), now(), 0, 1, 1, 'develop-admin');
update id set `value`=@id where name='admin';

# переводы
INSERT INTO txt (id, lang, txt, mtime, muser) VALUES ('my-widget-divcode', 'ru', 'HTML код для размещения на сайте', now(), 1);
update txt set txt='JavaScript код для размещения на сайте' where id='my-widget-jscode' and lang='ru';
INSERT INTO txt (id, lang, txt, mtime, muser) VALUES ('my-widget-buttontextcolor', 'ru', 'Цвет текста на кнопках', now(), 1);
INSERT INTO txt (id, lang, txt, mtime, muser) VALUES ('my-widget-preview', 'ru', 'Предварительный просмотр', now(), 1);
