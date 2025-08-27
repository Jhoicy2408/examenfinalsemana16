<?php
$host = 'localhost';
$dbname = 'usuarios_idat';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $mensaje = "";

    // 1️⃣ Crear usuario
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion"]) && $_POST["accion"] === "crear") {
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];

        $sql = "INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)";
        $statement = $conexion->prepare($sql);
        $statement->execute([
            "nombre" => $nombre,
            "email" => $email
        ]);

        header("Location: index.php");
        exit;
    }

    // 2️⃣ Eliminar usuario
    if (isset($_GET["eliminar"])) {
        $id = $_GET["eliminar"];

        $sql = "DELETE FROM usuarios WHERE id = :id";
        $statement = $conexion->prepare($sql);
        $statement->execute(["id" => $id]);

        // Redirigir directamente sin mostrar mensaje
    header("Location: index.php");
    exit;

    }

    // 3️⃣ Listar usuarios
    $statement = $conexion->query("SELECT * FROM usuarios");
    $usuarios = $statement->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
    exit;
}

require "index.view.php";
