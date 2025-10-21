# API de Autenticación - Documentación

## � Estado del Servidor

El servidor Laravel está corriendo en: **http://127.0.0.1:8001**

## ✅ Ruta de Prueba

**GET** `/api/test` - Verifica que la API esté funcionando

## �🔐 Endpoints de Autenticación

### 1. Login

**POST** `/api/login`

Permite autenticar un usuario y obtener un token de acceso.

#### Parámetros:

```json
{
    "email": "admin@ejemplo.com",
    "password": "admin123"
}
```

#### Respuesta exitosa (200):

```json
{
    "success": true,
    "message": "Login exitoso",
    "data": {
        "user": {
            "id": 11,
            "name": "Administrador",
            "email": "admin@ejemplo.com",
            "email_verified_at": "2025-10-21T20:45:37.000000Z",
            "created_at": "2025-10-21T20:45:37.000000Z",
            "updated_at": "2025-10-21T20:45:37.000000Z"
        },
        "token": "1|abcdef123456...",
        "token_type": "Bearer"
    }
}
```

#### Respuesta de error (401):

```json
{
    "success": false,
    "message": "Credenciales incorrectas"
}
```

### 2. Logout

**POST** `/api/logout`

Cierra la sesión del usuario autenticado.

#### Headers requeridos:

```
Authorization: Bearer {token}
```

#### Respuesta exitosa (200):

```json
{
    "success": true,
    "message": "Logout exitoso"
}
```

### 3. Perfil del usuario

**GET** `/api/profile`

Obtiene los datos del usuario autenticado.

#### Headers requeridos:

```
Authorization: Bearer {token}
```

#### Respuesta exitosa (200):

```json
{
    "success": true,
    "data": {
        "id": 11,
        "name": "Administrador",
        "email": "admin@ejemplo.com",
        "email_verified_at": "2025-10-21T20:45:37.000000Z",
        "created_at": "2025-10-21T20:45:37.000000Z",
        "updated_at": "2025-10-21T20:45:37.000000Z"
    }
}
```

## 🧪 Ejemplos de uso con cURL

### Login:

```bash
# Primero, verifica que la API funciona:
curl -X GET "http://127.0.0.1:8001/api/test" -H "Accept: application/json"

# Luego, haz login:
curl -X POST "http://127.0.0.1:8001/api/login" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@ejemplo.com",
    "password": "admin123"
  }'
```

### Obtener perfil:

```bash
curl -X GET "http://127.0.0.1:8001/api/profile" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Logout:

```bash
curl -X POST "http://127.0.0.1:8001/api/logout" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## 👤 Usuario de prueba

Para probar el login, puedes usar:

-   **Email:** admin@ejemplo.com
-   **Contraseña:** admin123

## 📝 Notas importantes

1. **Tokens**: Los tokens generados por Sanctum no tienen fecha de expiración por defecto
2. **Seguridad**: En producción, considera implementar expiración de tokens
3. **Headers**: Todas las rutas protegidas requieren el header `Authorization: Bearer {token}`
4. **CORS**: Asegúrate de configurar CORS si vas a consumir la API desde un frontend
