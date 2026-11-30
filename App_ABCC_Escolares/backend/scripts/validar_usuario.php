<?php

session_start();

// Recuperar los datos enviados mediante POST
$user = $_POST['caja_usuario'] ?? '';
$pass = $_POST['caja_password'] ?? '';

// Cifrar los datos mediante SHA-256
$user_cifrado = hash('sha256', $user);
$pass_cifrada = hash('sha256', $pass);

// Importar archivo de conexión
require_once __DIR__ . '/../config/database/conexion_mysql_escuela.php';

try {

    // Crear objeto de conexión
    $con = new ConexionBDEscuela();

    // Obtener conexión PDO
    $conexion = $con->getConexion();

    // Preparar consulta SQL
    $sql = "SELECT * FROM Usuarios WHERE usuario = :usuario AND password = :password";

    $stmt = $conexion->prepare($sql);

    // Asociar parámetros
    $stmt->bindParam(':usuario', $user_cifrado);
    $stmt->bindParam(':password', $pass_cifrada);

    // Ejecutar consulta
    $stmt->execute();

    // Recuperar resultados
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Comprobar si existe el usuario
    if (count($resultado) == 1) {

        session_regenerate_id(true);

        $_SESSION['usuario_autenticado'] = true;
        $_SESSION['nombre_usuario'] = $user;

        // Acceso permitido
        header("Location: ../../frontend/menu_principal.php");
        exit;

    } else {

        // Usuario o contraseña incorrectos
        header("Location: ../../frontend/no_encontrado.php");
        exit;

    }

} catch (PDOException $e) {

    // Mostrar error durante las pruebas locales
    echo "Error en la consulta: " . $e->getMessage();

}

?>