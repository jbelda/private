<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel MongoDB API</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .endpoint {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .method {
            font-weight: bold;
            color: #007bff;
        }
        .url {
            font-family: monospace;
            background: #e9ecef;
            padding: 2px 6px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Laravel MongoDB API</h1>
        <p>API REST con Laravel y MongoDB Atlas</p>
        
        <h2>📋 Endpoints disponibles:</h2>
        
        <div class="endpoint">
            <div class="method">POST</div>
            <div class="url">/api/auth/login</div>
            <div>Iniciar sesión</div>
        </div>
        
        <div class="endpoint">
            <div class="method">POST</div>
            <div class="url">/api/auth/register</div>
            <div>Registrar usuario</div>
        </div>
        
        <div class="endpoint">
            <div class="method">POST</div>
            <div class="url">/api/auth/logout</div>
            <div>Cerrar sesión</div>
        </div>
        
        <div class="endpoint">
            <div class="method">GET</div>
            <div class="url">/api/auth/verify</div>
            <div>Verificar token</div>
        </div>
        
        <div class="endpoint">
            <div class="method">POST</div>
            <div class="url">/api/auth/refresh</div>
            <div>Renovar token</div>
        </div>
        
        <h2>🔧 Modelos disponibles:</h2>
        <ul>
            <li><strong>Usuario</strong> - Gestión de usuarios</li>
            <li><strong>Wallet</strong> - Gestión de billeteras</li>
        </ul>
        
        <h2>⚡ Servicios disponibles:</h2>
        <ul>
            <li><strong>AuthService</strong> - Autenticación JWT</li>
            <li><strong>UsuarioService</strong> - Lógica de usuarios</li>
            <li><strong>WalletService</strong> - Lógica de billeteras</li>
        </ul>
        
        <h2>📚 Documentación:</h2>
        <div class="endpoint">
            <div class="method">GET</div>
            <div class="url">/swagger.html</div>
            <div>Documentación interactiva con Swagger UI</div>
        </div>
        
        <div class="endpoint">
            <div class="method">GET</div>
            <div class="url">/swagger.json</div>
            <div>Especificación OpenAPI en formato JSON</div>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="/swagger.html" style="background: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                📖 Ver Documentación Swagger
            </a>
        </div>
    </div>
</body>
</html>