create database restaurante;
use restaurante;

create table user(
    id int primary key auto_increment,
    nome varchar(50) not null,
    email varchar(50) not null,
    senha varchar(20) not null,
);

insert user values (0, "Lanchonete Nova Era", "era@email.com", "123456");

CREATE TABLE produtos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    figura varchar(50) NOT NULL
);

INSERT INTO produtos (nome, preco, figura) VALUES ('Pizza Hut', 25.99, "../img/e7db4b08f5ddf624c2e2c0f59349b609.jpg");
INSERT INTO produtos (nome, preco, figura) VALUES ('Coca cola', 2.99, "../img/b039393cb04e97d305ab432f4b6e0f01.jpg");
INSERT INTO produtos (nome, preco, figura) VALUES ('Suco Natural', 3.99, "../img/8e4314d7530ce4c043beef8b7631d046.jpg");
INSERT INTO produtos (nome, preco, figura) VALUES ('Coxinha', 4.99, "../img/a223c4972a5fad98f34108499058b5e7.jpg");
INSERT INTO produtos (nome, preco, figura) VALUES ('Cento de salgados', 39.99, "../img/3e5b4034b8318150c622e4c1b4b44124.jpg");
INSERT INTO produtos (nome, preco, figura) VALUES ('Cerveja 300 ml', 8.99, "../img/1280d145695bcfc5eab739b517c0fe87.jpg");
INSERT INTO produtos (nome, preco, figura) VALUES ('Cerveja 500 ml', 12.00, "../img/1280d145695bcfc5eab739b517c0fe87.jpg");


CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_produto INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
)