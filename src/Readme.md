# Práctica 10. Docker

## Descripción:
Esta práctica tiene como objetivo desplegar una aplicación web LAMP utilizando Docker y Docker Compose.
Se ha desarrollado un chat básico en PHP que se conecta a una base de datos MySQL, con persistencia de datos y gestión de la base mediante PHPMyAdmin.

Se incluyen los siguientes elementos:
- Contenedor Web: Apache + PHP con los archivos index.php y db_test.php.
- Contenedor MySQL: Base de datos teo_db con usuario teo y persistencia de datos en datadir/.
- Contenedor PHPMyAdmin: Para administración gráfica de la base de datos.
- Capturas de todo el proceso, mostrando la construcción de imágenes, ejecución de contenedores y pruebas en navegador.

## Parte 1.

### Crear carpeta src e index
Debemos de crear un directorio en nuestra máquina, donde añadiremos la carpeta "src/", donde a continuación añadiremos el archivo "index.php".

### Dockerfile con PHP Apache
En este caso debemos de crear un dockerfile, el cual contenga la siguiente información:

![Imagen Dockerfile](capturas/Paso1-5/DockerFile.png)

### Construir imagen docker
Ahora construiremos la imagen desde PowerShell, donde utilizaremos el siguiente comando:
```
docker built -t php-apache-info
```

![Imagen en el powershell](capturas/Paso1-5/DockerBuild.png)

### Ejecutar contenedor y comprobar
Intentaremos ejecutar el contenedor utilizando el siguiente comando:
```
docker run -d -p 8080:80 --name phpinfo-container php-apache-info
```

![Docker run](capturas/Paso1-5/DockerRun.png)

A continuación también accederemos al navegador para comprobar que todo este yendo de maravilla. Para ello accederemos a la siguiente URL:
```
http://localhost:8080
```

![Navegador](capturas/Paso1-5/Nav1.png)

### Listar y detener contenedor
En este paso debemos de ver que contenedores están corriendo, para ello ejecutamos el comando a continuación:
```
docker ps
```

![Docker ps](capturas/Paso1-5/DockerPs.png)

Ahora debemos de apagar este contenedor:
```
docker stop phpinfo-container
```

![Docker stop](capturas/Paso1-5/DockerStop.png)

## Parte 2.

### Crear docker-compose con MySQL
A continuación, debemos de crear el "docker-compose.yml" el cual contendra la siguiente información:

![Docker Compose](capturas/Paso6-8/DockerCompose.png)

### Definir volumen datadir
En este paso crearemos la carpeta "datadir", la cual contendra todos los datos de la base de datos:

![Datadir](capturas/Paso6-8/Datadir.png)

### Agregar db_test y rebuild
Añadiremos otro archivo ".php", el cual se llamara "db_test.php", el cual nos servira como una prueba a continuación. En este archivo vamos a añadir lo siguiente:

![db_test.php](capturas/Paso6-8/DB_test.png)

Vamos a cambiar unas cosas en el dockerfile:

![Cambio Dockerfile](capturas/Paso6-8/CambioDockerfile.png)

Actualmente, para poder ver si funciona, debemos de hacer lo siguiente desde la terminal de PowerShell:
```
docker-compose build
```

![Docker Compose build](capturas/Paso6-8/Build2.png)

Y debemos de encender los contenedores:
```
docker-compose up -d
```

![Docker Compose up](capturas/Paso6-8/ComposeUp.png)

Y desde el navegador nos saldrá lo siguiente:

![Navegador](capturas/Paso6-8/Navegador2.png)

## Parte 3.

### Anadir PHPMyAdmin al compose
En el "docker-compose.yml" añadiremos a continuación PhpMyAdmin, para ello dejaremos este archivo de la siguiente manera:

![Cambio Compose](capturas/Paso9-10/CambioCompose.png)

Debemos de volver a hacer un "build" y un "up -d", para ello ejecutamos lo siguinte:
```
docker-compose build
docker-compose up -d
```

![Docker Compose up](capturas/Paso9-10/ComposeUp2.png)

Accederemos a PhpMyAdmin dede el navegador, donde aparecera lo siguiente:

![PhpMyAdmin](capturas/Paso9-10/Nav2PhpMyAdmin.png)

### Modificar index y desplegar
Como último paso, vamos a modificar el archivo "index.php", donde añadiremos el código que nos ha proporcionado el mejor profesor de todos, Miquel. Lo único que debemos de cambiar a este código son las variables de entorno, porque sino nos va a dar error.

![Modificacion index.php](capturas/Paso9-10/ModificacionIndex.png)

Volveremos a hacer otro "build" y otro "up -d".
En el navegador nos aparecera lo siguiente:

![Aplicacion](capturas/Paso9-10/Nav3Aplicacion.png)

Aquí podremos añadir comentarios, y con esto finalizamos esto.
