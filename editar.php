<?php
$host = 'localhost';
$dbname = 'usuarios_idat';
$username = 'root';
$password = '';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtener datos del usuario
    if (isset($_GET["id"])) {
        $id = $_GET["id"];
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $statement = $conexion->prepare($sql);
        $statement->execute(["id" => $id]);
        $usuario = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            echo "Usuario no encontrado.";
            exit;
        }
    }

    // Actualizar usuario
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];

        $sql = "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id";
        $statement = $conexion->prepare($sql);
        $statement->execute([
            "id" => $id,
            "nombre" => $nombre,
            "email" => $email
        ]);

        header("Location: index.php");
        exit;
    }

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>Editar Usuario</h1>
    <form action="editar.php" method="POST" class="form-card">
      <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

      <label for="nombre">Nombre</label>
      <input type="text" id="nombre" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

      <label for="email">Correo Electrónico</label>
      <input type="email" id="email" name="email" value="<?php echo $usuario['email']; ?>" required>

      <div class="botones">
        <button type="submit" class="btn-actualizar">Actualizar</button>
        <a href="index.php" class="btn-cancelar">Cancelar</a>
      </div>
    </form>
  </div>
</body>
</html>
