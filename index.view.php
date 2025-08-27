<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
  <title>Gestión de Usuarios</title>
  
</head>
<body>

  <h1>Gestión de Usuarios</h1>


  <!-- Formulario AGREGAR -->
  <h2>Agregar Usuario</h2>
  <form action="index.php" method="POST">
    <input type="hidden" name="accion" value="crear">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="email" placeholder="Correo electrónico" required>
    <button type="submit">Agregar</button>
  </form>

  <!-- Tabla -->
  <h2>Lista de Usuarios</h2>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Acciones</th>
    </tr>
    <?php foreach ($usuarios as $usuario) { ?>
    <tr>
      <td><?php echo $usuario["id"]; ?></td>
      <td><?php echo $usuario["nombre"]; ?></td>
      <td><?php echo $usuario["email"]; ?></td>

      <td class="acciones">
        <a href="editar.php?id=<?php echo $usuario['id']; ?>" class="btn-editar">Editar</a>
        <a href="index.php?eliminar=<?php echo $usuario['id']; ?>" class="btn-eliminar">Eliminar</a>
      </td>

    </tr>
    <?php } ?>
  </table>



</body>
</html>
