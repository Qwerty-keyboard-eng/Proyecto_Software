<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABM de Usuarios</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f9; }
        .container { width: 90%; max-width: 1100px; margin: 20px auto; padding: 20px; background-color: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; }
        .nav a:hover { text-decoration: underline; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 5px; font-weight: bold; }
        .success { background-color: #d4edda; color: #1fc245ff; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #cb1325ff; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="index.php?action=list">Listado de Usuarios</a> |
            <a href="index.php?action=create">Alta Usuario</a>
        </div>
        <hr>

        <?php
        if (!empty($controller->message)) {
            $class = (strpos($controller->message, 'Éxito') !== false) ? 'success' : 'error';
            echo "<div class='message {$class}'>{$controller->message}</div>";
        }
        ?>