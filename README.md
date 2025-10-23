# Proyecto Canchas SV

Este proyecto es una aplicación web desarrollada en **PHP** que permite la gestión y reserva de canchas deportivas. Para ejecutarlo correctamente en tu entorno local, sigue los pasos que se detallan a continuación.

## Requisitos previos
Antes de iniciar, asegúrate de tener instalados los siguientes componentes:
- XAMPP
- PHP 8.2 o superior
- Composer

## Instalación del proyecto
1. Clona el repositorio dentro del directorio de XAMPP:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/usuario/software-canchas-TPI115-Front.git
   ```

2. Ingresa al proyecto:
   ```bash
   cd software-canchas-TPI115-Front
   ```

3. Crea un archivo `.env` en la raíz del proyecto con el siguiente contenido:
   ```env
   APP_ENV=localhost
   DB_HOST=127.0.0.1
   DB_NAME=canchas_db
   DB_USER=root
   DB_PASS=
   ```

4. Instala las dependencias con Composer:
   ```bash
   composer install
   ```

5. Inicia el servidor local:
   ```bash
   php -S localhost:8080 -t public
   ```

6. Abre el navegador y visita:  
   [http://localhost:8080](http://localhost:8080)

## Notas
- Asegúrate de tener **Apache** y **MySQL** activos en XAMPP.  
- Crea previamente la base de datos `canchas_db`.  
- Si el puerto 8080 está ocupado, puedes usar otro (por ejemplo, 8000).

**Autor:** Equipo de 03
**Versión:** 1.0.0
