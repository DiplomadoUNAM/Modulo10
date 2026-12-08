<?php
# Utilizar http_build_query para pasarle la variable "finalizada" con el valor de time()
# El URL debe verse similar a: login.php?finalizada=12345678
# El número se obtiene de la función time
if($_SERVER['REQUEST_METHOD'] === 'GET') {
    $queryString = http_build_query(['finalizada' => time()]);
    $login_url = "login.php?" . $queryString;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>
        <a href="<?php echo htmlspecialchars($login_url) ?>">
            Cerrar sesión
        </a>
    </p>
</body>
</html>
