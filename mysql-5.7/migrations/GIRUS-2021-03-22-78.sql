alter table media
    modify type enum('', 'SightModel') not null default '',
    add resize tinyint default 1;
update media, sight set media.type='SightModel', media.resize=1 where media.name=sight.img;

alter table media modify type enum('', 'SightModel', 'TargetModel') not null default '';
update media, target set media.type='TargetModel', media.resize=1 where media.name=target.img;

alter table media modify type enum('', 'SightModel', 'TargetModel', 'TourModel') not null default '';
update media, tour set media.type='TourModel', media.resize=1 where media.name=tour.img;

create index tour_img_index on tour (img);
