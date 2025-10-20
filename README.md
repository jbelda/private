# 🚀 Laravel MongoDB API - ePayco

API REST con autenticación JWT, gestión de usuarios y billeteras digitales usando Laravel y MongoDB Atlas.

## 📋 Tabla de Contenidos

- [Requisitos del Sistema](#requisitos-del-sistema)
- [Instalación](#instalación)
- [Configuración de Base de Datos](#configuración-de-base-de-datos)
- [Configuración de Variables de Entorno](#configuración-de-variables-de-entorno)
- [Levantamiento del Servidor](#levantamiento-del-servidor)
- [Endpoints de la API](#endpoints-de-la-api)
- [Autenticación JWT](#autenticación-jwt)
- [Estructura del Proyecto](#estructura-del-proyecto)
- [Troubleshooting](#troubleshooting)

## 🔧 Requisitos del Sistema

- **PHP**: 8.1 o superior
- **Composer**: 2.0 o superior
- **MongoDB**: 4.4 o superior (MongoDB Atlas recomendado)
- **Servidor Web**: Apache/Nginx (opcional para desarrollo)

### Extensiones PHP Requeridas

```ini
extension=mongodb
extension=openssl
extension=json
extension=curl
```

## 📦 Instalación

### 1. Clonar el Repositorio

```bash
git clone <repository-url>
cd private
```

### 2. Instalar Dependencias

```bash
composer install
```

### 3. Configurar Variables de Entorno

```bash
cp .env.example .env
```

## 🗄️ Configuración de Base de Datos

### MongoDB Atlas (Recomendado)

Esta aplicación utiliza **MongoDB Atlas** (MongoDB Cloud) como base de datos principal.

#### Pasos para configurar MongoDB Atlas:

1. **Crear cuenta en MongoDB Atlas**
   - Visita [MongoDB Atlas](https://www.mongodb.com/cloud/atlas)
   - Crea una cuenta gratuita

2. **Crear un cluster**
   - Selecciona "Build a Database"
   - Elige el plan gratuito (M0)
   - Selecciona la región más cercana
   - Nombra tu cluster

3. **Configurar acceso a la base de datos**
   - Crea un usuario de base de datos
   - Configura las IPs permitidas (0.0.0.0/0 para desarrollo)

4. **Obtener la cadena de conexión**
   - Ve a "Connect" en tu cluster
   - Selecciona "Connect your application"
   - Copia la cadena de conexión

### Configuración en Laravel

Edita el archivo `.env` con la información de tu MongoDB Atlas:

```env
# Base de datos MongoDB
DB_CONNECTION=mongodb
DB_DSN=mongodb+srv://usuario:password@cluster.mongodb.net/?retryWrites=true&w=majority
DB_HOST=cluster.mongodb.net
DB_PORT=27017
DB_DATABASE=epayco
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password

# Configuración SSL para MongoDB Atlas
DB_SSL=true
DB_AUTH_SOURCE=admin
```

## ⚙️ Configuración de Variables de Entorno

### Variables Principales

```env
# Aplicación
APP_NAME="ePayco API"
APP_ENV=local
APP_KEY=base64:tu_clave_aqui
APP_DEBUG=true
APP_URL=http://localhost:8000

# Base de datos MongoDB
DB_CONNECTION=mongodb
DB_DSN=mongodb+srv://usuario:password@cluster.mongodb.net/?retryWrites=true&w=majority
DB_HOST=cluster.mongodb.net
DB_PORT=27017
DB_DATABASE=epayco
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
DB_SSL=true
DB_AUTH_SOURCE=admin

# JWT Configuration
JWT_SECRET=tu_jwt_secret_muy_largo_y_seguro
JWT_TTL=60
JWT_REFRESH_TTL=20160

# Mail Configuration (para envío de códigos de confirmación)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu_email@gmail.com
MAIL_PASSWORD=tu_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@epayco.com
MAIL_FROM_NAME="ePayco"
```

### Generar Claves

```bash
# Generar APP_KEY
php artisan key:generate

# Generar JWT_SECRET
php artisan jwt:secret
```

## 🚀 Levantamiento del Servidor

### Opción 1: Servidor de Desarrollo (Recomendado para desarrollo)

```bash
php artisan serve
```

El servidor estará disponible en: `http://localhost:8000`

### Opción 2: Con XAMPP/WAMP/Laragon

1. **XAMPP:**
   ```bash
   # Copiar proyecto a htdocs
   cp -r . /xampp/htdocs/epayco-api
   
   # Iniciar Apache desde XAMPP Control Panel
   # Acceder a: http://localhost/epayco-api/public
   ```

2. **WAMP:**
   ```bash
   # Copiar proyecto a www
   cp -r . /wamp64/www/epayco-api
   
   # Iniciar WAMP
   # Acceder a: http://localhost/epayco-api/public
   ```

3. **Laragon:**
   ```bash
   # Copiar proyecto a www
   cp -r . /laragon/www/epayco-api
   
   # Iniciar Laragon
   # Acceder a: http://epayco-api.test
   ```

### Opción 3: Docker (Opcional)

```bash
# Crear docker-compose.yml
version: '3.8'
services:
  app:
    build: .
    ports:
      - "8000:8000"
    environment:
      - DB_CONNECTION=mongodb
      - DB_DSN=mongodb+srv://usuario:password@cluster.mongodb.net/?retryWrites=true&w=majority
    volumes:
      - .:/var/www/html
```

## 📡 Endpoints de la API

### 🔐 Autenticación

| Método | Endpoint | Descripción | Autenticación |
|--------|----------|-------------|----------------|
| `POST` | `/api/auth/login` | Iniciar sesión | No |
| `POST` | `/api/auth/register` | Registrar usuario | No |
| `POST` | `/api/auth/logout` | Cerrar sesión | Sí |
| `GET` | `/api/auth/verify` | Verificar token | Sí |
| `POST` | `/api/auth/refresh` | Renovar token | Sí |

### 👤 Gestión de Usuarios

| Método | Endpoint | Descripción | Autenticación |
|--------|----------|-------------|----------------|
| `GET` | `/api/usuarios` | Listar usuarios | No |
| `POST` | `/api/usuarios` | Crear usuario | No |
| `GET` | `/api/usuarios/{id}` | Mostrar usuario | No |
| `PUT` | `/api/usuarios/{id}` | Actualizar usuario | No |
| `DELETE` | `/api/usuarios/{id}` | Eliminar usuario | No |
| `GET` | `/api/usuarios/saldo` | Obtener saldo | Sí |
| `GET` | `/api/usuarios/search/{search}` | Buscar usuarios | No |
| `POST` | `/api/usuarios/recarga` | Recargar saldo | No |
| `POST` | `/api/usuarios/pagar` | Realizar pago | Sí |
| `POST` | `/api/usuarios/confirmar-pago` | Confirmar pago | Sí |

### 🌐 Web

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| `GET` | `/` | Información de la API |

## 🔑 Autenticación JWT

### Flujo de Autenticación

1. **Registro/Login** → Obtener token JWT
2. **Usar token** → Incluir en header `Authorization: Bearer {token}`
3. **Logout** → Invalidar token

### Ejemplo de Uso

```bash
# 1. Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"usuario@ejemplo.com","password":"password123"}'

# 2. Usar token en peticiones protegidas
curl -X GET http://localhost:8000/api/usuarios/saldo \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."

# 3. Logout
curl -X POST http://localhost:8000/api/auth/logout \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

## 📁 Estructura del Proyecto

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php      # Autenticación
│   └── UsuarioController.php  # Gestión de usuarios
├── Models/
│   ├── Usuario.php            # Modelo de usuario
│   ├── Wallet.php             # Modelo de billetera
│   └── Recarga.php            # Modelo de transacciones
├── Services/
│   ├── AuthService.php         # Lógica de autenticación
│   ├── UsuarioService.php     # Lógica de usuarios
│   └── WalletService.php      # Lógica de billeteras
config/
├── database.php               # Configuración de BD
├── jwt.php                    # Configuración JWT
└── mail.php                   # Configuración de correo
routes/
├── api.php                    # Rutas de la API
└── web.php                    # Rutas web
```

## 🔧 Troubleshooting

### Problemas Comunes

#### 1. Error de conexión a MongoDB

```bash
# Verificar configuración
php artisan config:cache
php artisan config:clear

# Verificar conexión
php artisan tinker
>>> DB::connection()->getPing()
```

#### 2. Error de JWT

```bash
# Regenerar secret
php artisan jwt:secret --force

# Limpiar cache
php artisan cache:clear
```

#### 3. Error de permisos

```bash
# Dar permisos a storage
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

#### 4. Error de extensiones PHP

```ini
# En php.ini, habilitar:
extension=mongodb
extension=openssl
extension=json
extension=curl
```

### Logs y Debugging

```bash
# Ver logs de Laravel
tail -f storage/logs/laravel.log

# Ver logs en tiempo real
php artisan serve --verbose
```

## 📞 Soporte

Para soporte técnico o reportar bugs, contacta al equipo de desarrollo.

---

**Desarrollado con ❤️ usando Laravel y MongoDB Atlas**