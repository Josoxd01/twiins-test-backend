# twiins-test-backend (Laravel API)
API de prueba con autenticación JWT, CRUD de **Empleados** y **Familiares**.

---

## Requisitos

- PHP >=7.3
- Composer
- MySQL/MariaDB (u otro motor compatible)
- Laravel 8
- Xampp
---

## Instalación

```bash
cd twiins-test-backend

composer install

cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Configura `.env` :

```env
APP_NAME=TwiinsTestBackend
APP_ENV=local
APP_KEY=base64:GENERADO
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=twiins_db
DB_USERNAME=root
DB_PASSWORD=
```

Migraciones:

```bash
php artisan migrate
```

Levantar servidor:

```bash
php artisan serve
XAMPP-> Activar Apache y MYSQL
# http://localhost:8000
```

---

## Modelos y esquema

**employees**
- id (PK)
- full_name (string, 250)
- email (string, 150, único)
- job (string, 150)
- entry_date (date)
- timestamps

**relatives**
- id (PK)
- employee_id (FK → employees.id)
- name (string, 250)
- relationship (string, 150)
- birth_date (date)
- timestamps

Relación: **Employee (1) → (N) Relatives**.

---

## Autenticación (JWT)

Las rutas protegidas usan `auth:api`.
Enviar token en cada request protegido:

```
Authorization: Bearer <TOKEN>
```

### Registrar usuario
**POST** `http://localhost:8000/api/register`
```json
{
  "name": "John Doe",
  "email": "john@mail.com",
  "password": "123456",
  "password_confirmation": "123456"
}
```

### Login (obtener token)
**POST** `http://localhost:8000/api/login`
```json
{
  "email": "john@mail.com",
  "password": "123456"
}
```

**Respuesta (ejemplo)**
```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOi...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": { "id": 1, "name": "John Doe", "email": "john@mail.com" }
}
```

### Usuario autenticado
**GET** `http://localhost:8000/api/me`  
Header: `Authorization: Bearer <TOKEN>`

---

## Endpoints: Employees (protegidos)

> Base: `http://localhost:8000/api/employee`

### Listar empleados
**GET** `http://localhost:8000/api/employee`  
**200 OK (ejemplo)**:
```json
{
  "status": true,
  "data": [
    {
      "id": 1,
      "full_name": "Ronad Araujos",
      "email": "ronald@gmail.com",
      "job": "Analista QAss",
      "entry_date": "2015-01-15",
      "created_at": "2025-09-19T02:21:21.000000Z",
      "updated_at": "2025-09-19T06:22:25.000000Z",
      "relatives": [
        {
          "id": 1,
          "employee_id": 1,
          "name": "María López",
          "relationship": "Esposa",
          "birth_date": "1990-07-12",
          "created_at": "2025-09-19T02:45:36.000000Z",
          "updated_at": "2025-09-19T02:45:36.000000Z"
        }
      ]
    }
  ]
}
```

### Crear empleado
**POST** `http://localhost:8000/api/employee`  
Body:
```json
{
  "full_name": "Ronald Araujo",
  "email": "ronald@gmail.com",
  "job": "Analista QA",
  "entry_date": "2015-01-15"
}
```
**201 Created**
```json
{ "status": true, "message": "Empleado creado correctamente" }
```

### Obtener empleado por ID
**GET** `http://localhost:8000/api/employee/1`  
**200 OK**
```json
{ "status": true, "data": { "id": 1, "full_name": "...", "email": "...", "job": "...", "entry_date": "YYYY-MM-DD" } }
```

### Actualizar empleado
**PUT** `http://localhost:8000/api/employee/1`  
Body (parcial o completo):
```json
{
  "full_name": "Nombre Actualizado",
  "email": "nuevo@mail.com",
  "job": "Cargo",
  "entry_date": "2020-01-01"
}
```
**200 OK**
```json
{ "status": true, "message": "Empleado actualizado correctamente" }
```

### Eliminar empleado
**DELETE** `http://localhost:8000/api/employee/1`  
**200 OK**
```json
{ "status": true, "message": "Empleado eliminado correctamente" }
```

---

## Endpoints: Relatives (protegidos)

> Base: `http://localhost:8000/api/relative`

### Listar familiares
**GET** `http://localhost:8000/api/relative`  
**200 OK (ejemplo)**
```json
{
  "status": true,
  "data": [
    {
      "id": 1,
      "employee_id": 1,
      "name": "María López",
      "relationship": "Esposa",
      "birth_date": "1990-07-12",
      "created_at": "2025-09-19T02:45:36.000000Z",
      "updated_at": "2025-09-19T02:45:36.000000Z"
    }
  ]
}
```

### Crear familiar
**POST** `http://localhost:8000/api/relative`  
Body:
```json
{
  "employee_id": 1,
  "name": "María López",
  "relationship": "Esposa",
  "birth_date": "1990-07-12"
}
```
**201 Created**
```json
{ "status": true, "message": "Familiar creado correctamente" }
```

### Obtener familiar por ID
**GET** `http://localhost:8000/api/relative/1`  
**200 OK**
```json
{ "status": true, "data": { "id": 1, "employee_id": 1, "name": "María López", "relationship": "Esposa", "birth_date": "1990-07-12" } }
```

### Actualizar familiar
**PUT** `http://localhost:8000/api/relative/1`  
(o **PATCH** `http://localhost:8000/api/relative/1`)  
Body:
```json
{
  "employee_id": 1,
  "name": "María L. Actualizado",
  "relationship": "Esposa",
  "birth_date": "1990-07-12"
}
```
**200 OK**
```json
{ "status": true, "message": "Familiar actualizado correctamente" }
```

### Eliminar familiar
**DELETE** `http://localhost:8000/api/relative/1`  
**200 OK**
```json
{ "status": true, "message": "Familiar eliminado correctamente" }
```

---

## Errores comunes

- **401 Unauthorized**: token faltante/expirado/inválido.
- **404 Not Found**: recurso no existe.
- **422 Unprocessable Entity**: validaciones fallidas (respuesta incluye `errors`).
- **500 Server Error**: error inesperado (ver `storage/logs/laravel.log`).

---

## Notas

- Endpoints de autenticación (register/login) **no** requieren token.
- Endpoints de `employee` y `relative` están bajo `auth:api`.
- Para Postman/Insomnia, usar `Authorization: Bearer <TOKEN>` devuelto por `/api/login`.
- Las repuestas de las preguntas se encuentran en el readme del Frontend
