drop database if exists hackathon;
create database hackathon;
use hackathon;

create table cards (
id int auto_increment primary key,
name varchar(200) not null,
description text null,
image varchar(255) null,
created_at timestamp default current_timestamp,
updated_at timestamp default current_timestamp on update current_timestamp
);
