create table utenti (
    username varchar(20) primary key, 
    email varchar(40) unique, 
    hash varchar(100), 
    banned bool default false, 
    admin bool default false
);

create table scores (
    id int auto_increment primary key, 
    score int, date datetime, 
    username varchar(20) not null, 
    foreign key (username) references utenti(username)
);
