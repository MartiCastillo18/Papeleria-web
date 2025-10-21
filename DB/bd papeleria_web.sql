CREATE DATABASE papeleria_web;

CREATE TABLE tb_categorias(
  id_categoria INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  categoria VARCHAR(255) NOT NULL
);

CREATE TABLE tb_productos(
  id_product INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_categoria INT NOT NULL,
  producto VARCHAR(255) NOT NULL,
  precio DECIMAL(10, 2) NOT NULL,
  imagen VARCHAR(255) NOT NULL,
  FOREIGN KEY (id_categoria) REFERENCES tb_categorias(id_categoria)
);

CREATE TABLE tb_ventas(
  id_venta INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  fecha DATETIME NOT NULL,
  correo VARCHAR(500) NOT NULL,
  total DECIMAL(10,2) NOT NULL
);

CREATE TABLE tb_detallesventas(
  id_dtll_venta INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_venta INT NOT NULL,
  id_product INT NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  cantidad INT NOT NULL,
  FOREIGN KEY (id_venta) REFERENCES tb_ventas(id_venta) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (id_product) REFERENCES tb_productos(id_product) ON DELETE CASCADE ON UPDATE CASCADE
);