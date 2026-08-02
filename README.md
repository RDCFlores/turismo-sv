# 🇸🇻 Catalogo Web de Lugares Turisticos de El Salvador

Aplicación web desarrollada con **Laravel** siguiendo el patrón de arquitectura **Modelo - Vista - Controlador (MVC)**. La información de los destinos turisticos se obtiene desde un archivo **JSON**, por lo que no es necesario utilizar una base de datos relacional.

---

# 📋 Caracteristicas

- ✅ Arquitectura MVC con Laravel.
- ✅ Lectura de datos desde un archivo JSON.
- ✅ Catalogo dinamico de lugares turisticos.
- ✅ Vista detallada de cada destino.
- ✅ Formulario de contacto con validación.
- ✅ Diseño responsivo con Tailwind CSS.
- ✅ Contenerización mediante Docker.

---

# 🚀 Requisitos

Para ejecutar el proyecto unicamente es necesario contar con:

- Docker
- Docker Compose

No es necesario instalar PHP, Composer, Laravel o un servidor web en el sistema operativo.

---

# ⚙️ Instalación

## 1. Clonar el repositorio

```bash
git clone https://github.com/RDCFlores/turismo-sv.git
cd turismo-sv
```

## 2. Levantar los contenedores

```bash
docker compose up -d
```

## 3. Acceder a la aplicación

Abrir el navegador en:

```text
http://localhost:8000
```

---

# 📁 Estructura del Proyecto

```
app/
├── Http/
│   └── Controllers/
│       └── LugarController.php

resources/
└── views/
    └── lugares/
        ├── index.blade.php
        └── show.blade.php

storage/
└── app/
    └── lugares.json

routes/
└── web.php
```

---

# 🏗️ Implementación del Patrón MVC

## Modelo (Fuente de Datos)

En este proyecto no se utiliza una base de datos relacional. La persistencia de la información se realiza mediante el archivo:

```
storage/app/lugares.json
```

Cada registro almacena la información correspondiente a un destino turistico, incluyendo:

- ID
- Titulo
- Departamento
- Categoria
- Descripción
- Clima
- Precios
- Actividades
- Imagen

---

## Controlador

Archivo:

```
app/Http/Controllers/LugarController.php
```

### Metodo `index()`

- Lee el archivo `lugares.json`.
- Convierte el contenido JSON a un arreglo PHP.
- Envia la colección de lugares a la vista principal.

### Metodo `show($id)`

- Busca el lugar turistico correspondiente al identificador recibido.
- Envia el registro encontrado a la vista de detalle.
- Retorna un error **404** si el lugar no existe.

### Metodo `contacto()`

- Valida los datos enviados desde el formulario.
- Procesa la solicitud.
- Muestra un mensaje de confirmación utilizando sesiones de Laravel.

---

## Vistas

### `index.blade.php`

Presenta el catalogo principal de lugares turisticos mediante tarjetas dinamicas.

Incluye:

- Hero principal.
- Tarjetas responsivas.
- Imagen de cada destino.
- Información resumida.
- Botón para consultar el detalle.

---

### `show.blade.php`

Muestra la información completa del destino seleccionado.

Incluye:

- Imagen principal.
- Descripción detallada.
- Departamento.
- Categoria.
- Clima.
- Precios.
- Actividades recomendadas.
- Formulario de contacto.

---

# 🛠️ Tecnologias Utilizadas

- Laravel
- PHP
- Blade
- Tailwind CSS
- Docker
- Docker Compose
- JSON

---

# 📸 Capturas de Pantalla

## Catalogo Principal

![Catalogo Principal](./public/images/capturas/catalogo.png)

*Figura 1: Vista principal del catalogo con la cuadricula de destinos turisticos.*

---

## Detalle del Lugar

![Detalle del Lugar](./public/images/capturas/detalles.png)

*Figura 2: Vista de detalle completo del lugar seleccionado.*

---

## Formulario de Contacto

![Formulario de Contacto](./public/images/capturas/contacto.png)

*Figura 3: Formulario de contacto y mensaje de confirmación de envio.*
