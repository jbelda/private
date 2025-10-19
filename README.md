# Laravel MongoDB API

API REST con autenticación JWT, gestión de usuarios y billeteras usando Laravel y MongoDB.

## Configuración

1. Instalar dependencias:
```bash
composer install
```

2. Configurar MongoDB en `.env`:
```env
DB_CONNECTION=mongodb
DB_DSN=mongodb+srv://usuario:password@cluster.mongodb.net/database
```

3. Ejecutar servidor:
```bash
php artisan serve
```

## Endpoints

### Autenticación
- `POST /api/auth/login` - Iniciar sesión
- `POST /api/auth/register` - Registrar usuario
- `POST /api/auth/logout` - Cerrar sesión
- `GET /api/auth/verify` - Verificar token
- `POST /api/auth/refresh` - Renovar token

## Modelos

- **Usuario** - Gestión de usuarios con autenticación JWT
- **Wallet** - Gestión de billeteras digitales

## Servicios

- **AuthService** - Autenticación JWT
- **UsuarioService** - Lógica de usuarios
- **WalletService** - Lógica de billeteras
