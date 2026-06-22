# Prueba Técnica Backend - CRUD de Libros y Autores (Laravel)

## Objetivo

Desarrollar una API RESTful utilizando Laravel que permita gestionar **Libros** y **Autores**, aplicando buenas prácticas de desarrollo backend:

* Estructura limpia
* Validaciones
* Manejo de errores
* Relaciones entre entidades

---

## Entidades

### Libro

* `id`
* `title` (string, requerido)
* `description` (string, opcional)
* `published_year` (integer, requerido)
* `author_id` (foreign key, requerido)

### Autor

* `id`
* `name` (string, requerido)
* `email` (string, requerido, único)

---

## Relaciones

* Un **Autor** puede tener muchos **Libros**
* Un **Libro** pertenece a un **Autor**

---

## Requisitos

### 1. CRUD de Autores

Endpoints esperados:

* `GET /authors` → listar autores
* `GET /authors/{id}` → obtener autor
* `POST /authors` → crear autor
* `PUT /authors/{id}` → actualizar autor
* `DELETE /authors/{id}` → eliminar autor

---

### CRUD de Libros

Endpoints esperados:

* `GET /books` → listar libros
* `GET /books/{id}` → obtener libro
* `POST /books` → crear libro
* `PUT /books/{id}` → actualizar libro
* `DELETE /books/{id}` → eliminar libro

---

## Validaciones obligatorias

### Autor:

* `name`: requerido
* `email`: requerido, formato válido, único

### Libro:

* `title`: requerido
* `published_year`: requerido, numérico
* `author_id`: requerido, debe existir en la tabla authors

---

## Manejo de errores

La API debe manejar correctamente:

* Recurso no encontrado → `404`
* Validación fallida → `422`
* Error interno → `500`

Ejemplo de respuesta esperada:

```json
{
  "message": "Validation error",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

---

## Formato de respuesta

Se espera consistencia en las respuestas. Ejemplo:

```json
{
  "data": {
    "id": 1,
    "title": "Clean Code"
  },
  "message": "Success"
}
```

---

## Pruebas

Se debe utilizar Postman (u otra herramienta) para:

* Probar endpoints correctamente
* Validar casos de error
* Mostrar ejemplos funcionales

---

## Entrega

* Repositorio en GitHub

---
