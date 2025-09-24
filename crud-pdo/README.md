# CRUD en PHP con PDO

Este es un proyecto simple que implementa un CRUD (Crear, Leer, Actualizar, Eliminar) en PHP utilizando PDO.

## Instalación

1. Crear la base de datos:
```sql
CREATE DATABASE ejemplo_crud;
USE ejemplo_crud;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);
