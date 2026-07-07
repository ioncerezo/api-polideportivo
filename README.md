# API de Gestión para Polideportivo
Este repositorio contiene el código de un proyecto para DWES donde he desarrollado una API para gestionar las actividades y los profesores de un polideportivo.
El proyecto no es una sola aplicación estática, sino que lo he ido evolucionando y refactorizando en distintas fases para mejorar la arquitectura. Por eso está dividido en varias carpetas:
- **v1 y v2:** Versiones iniciales del proyecto desarrolladas en PHP nativo, donde se sentaron las bases de la lógica de negocio y la conexión a datos.
- **v3 y v4:** Evolución de la API, dando el salto al framework Laravel, mejorando la estructura, el enrutamiento y la seguridad de los endpoints.
- **microservicio:** Una API independiente creada en Java utilizando Spring Boot, encargada exclusivamente de la gestión de los profesores (profesoresAPI), demostrando un enfoque de arquitectura orientada a microservicios.
  
## Recursos adicionales
Para que sea más fácil levantar y probar el proyecto, en la raíz he incluido:
Base de datos: El script cerezo_valero_ion_DWES05.sql con la estructura necesaria para que todo funcione.
Pruebas de la API: El archivo Polideportivo.postman_collection.json listo para importar en Postman y testear los endpoints directamente.
Esquema: Un diagrama de la estructura en images/arquitectura.png.

## Puesta en marcha

Como el proyecto consta de varias fases y tecnologías, aquí tienes los pasos para levantar cada parte:

1. Base de datos

Lo primero es montar la base de datos. Importa el archivo cerezo_valero_ion_DWES05.sql en tu gestor de MySQL/MariaDB (puedes usar XAMPP, Docker, Workbench, etc.).

Asegúrate de revisar los archivos de configuración de base de datos en cada versión para ajustar el usuario, contraseña y puerto si es necesario.

2. Levantar las versiones PHP (v1 y v2)

Estas versiones son PHP nativo. Puedes moverlas a tu carpeta htdocs si usas XAMPP, o simplemente levantar el servidor integrado de PHP desde la terminal dentro de la carpeta correspondiente:
```
php -S localhost:8000 -t public/
```

3. Levantar las versiones Laravel (v3 y v4)

Para estas versiones necesitarás tener instalado Composer. Entra en la carpeta v3 o v4 y ejecuta:
```
# Instalar dependencias
composer install

# Copiar el archivo de entorno (y configurar la BD dentro)
cp .env.example .env

# Generar la key de la aplicación
php artisan key:generate

# Levantar el servidor
php artisan serve
```

4. Levantar el microservicio (Spring Boot)

Para levantar la API de profesores hecha en Java, ve a la carpeta microservicio/profesoresAPI. No necesitas tener Maven instalado porque incluye el wrapper (mvnw). Solo necesitas tener Java instalado.

En Linux/Mac:
```
./mvnw spring-boot:run

```
En Windows:
```
mvnw.cmd spring-boot:run
```

5. Probar la API

Abre Postman, importa la colección Polideportivo.postman_collection.json que está en la raíz del repositorio, y ya tendrás todas las peticiones listas para disparar contra los diferentes endpoints.
