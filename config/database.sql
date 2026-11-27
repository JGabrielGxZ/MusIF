create database musifdb;
use musifdb;
create table usuario(
id int primary key auto_increment,
matricula bigint unique not null,
email varchar(200) unique not null,
senha varchar(200) not null,
nome varchar(200) not null
);
insert into usuario(matricula, email, senha, nome) values (20241134010011, "j.gabriel5178@gmail.com", "$2y$10$Bpncj4gho00XJNaxzGSh1OBiTKz3AZEpEYFSQ144.Z2PRwRzp/N1W", "José Gabriel");
select * from usuario;


create table instrumentos(
id int primary key auto_increment,
cod int unique,
nome varchar(150) not null,
modelo varchar(200)
);


-- ETAPA 2: se o musifdb já existe, rode só daqui para baixo
alter table instrumentos add marca varchar(100);
alter table instrumentos add estado varchar(20) not null default "bom";
alter table instrumentos add patrimonio varchar(50) unique;
alter table instrumentos add status varchar(20) not null default "disponivel";

create table solicitante(
id int primary key auto_increment,
matricula varchar(20) unique not null,
nome varchar(200) not null
);

create table emprestimos(
id int primary key auto_increment,
id_instrumento int not null,
id_solicitante int not null,
id_usuario int not null,
data_retirada datetime not null,
data_devolucao datetime,
observacao varchar(255),
foreign key (id_instrumento) references instrumentos(id),
foreign key (id_solicitante) references solicitante(id),
foreign key (id_usuario) references usuario(id)
);


-- ETAPA 3: cor do instrumento (duas guitarras iguais podem mudar só na cor)
-- Se o musifdb já existe, rode só este comando
alter table instrumentos add cor varchar(50);
