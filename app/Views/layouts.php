<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index,follows">
    <meta name="descripcion" content="hola mundo con base de datos, hola + crud">
    <title>Hola con CRUD</title>
    <link rel="icon" href="<?= BASE_URL? rtrim(BASE_URL,'/'):''?>/imagenes/logo.ico>
    <link rel="stylesheet" href="<?= BASE_URL? rtrim(BASE_URL,'/'):''?>/assets/css/style.css">
</head>
<body>
    <header class="container">
        <h1>
            <a href="">👋Hola Mundo - MVC + PHP + MYSQL</a>
        </h1>
        <Nav>
            <a href="<?= BASE_URL? rtrim(BASE_URL,'/'):''?>">Mensajes</a>
            <a href="<?= BASE_URL? rtrim(BASE_URL,'/'):''?>">Mensajes</a>
        </Nav>
        
    </header>
    <main class="container">
        <?php include $ViewFile;?>
    </main>
    <footer class="container footer">
        <small>
            hecho con corazón en PHP MCV
        </small>
    </footer>
</body>
</html>