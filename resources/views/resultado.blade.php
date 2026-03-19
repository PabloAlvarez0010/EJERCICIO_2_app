<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos del contacto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f7;
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }

        .dato {
            margin: 12px 0;
            padding: 10px;
            background: #f8f9fa;
            border-left: 5px solid #0d6efd;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #198754;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
        }

        a:hover {
            background: #157347;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Información del contacto</h1>

        <div class="dato"><strong>Nombre:</strong> {{ $contacto['nombre'] }}</div>
        <div class="dato"><strong>Teléfono:</strong> {{ $contacto['telefono'] }}</div>
        <div class="dato"><strong>Dirección:</strong> {{ $contacto['direccion'] }}</div>
        <div class="dato"><strong>Email:</strong> {{ $contacto['email'] }}</div>
        <div class="dato"><strong>Estado civil:</strong> {{ $contacto['estado_civil'] }}</div>

        <a href="{{ route('formulario') }}">Volver al formulario</a>
    </div>
</body>
</html>
