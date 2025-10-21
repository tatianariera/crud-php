<?php
include "db.php";

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuarios</title>
</head>
<body>
    <h1>Usuarios</h1>
    <a href="create.php">Nuevo usuario</a>
    <table>
        <th>Id</th>
        <th>Nombre</th>
        <th>Email</th>

        <?php while ($row = mysqli_fetch_assoc($result)) {?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
        <td>
            <a href="update.php?id=<?php echo $row['id']; ?>">Editar</a> |
            <a href="delete.php?id=<?php echo $row['id']; ?>">Eliminar</a>
        </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
