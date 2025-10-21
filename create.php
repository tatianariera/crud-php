<?php

include "db.php";

if (isset($_POST['save'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn, "INSERT INTO users (name, email) VALUES ('$name', '$email')");
    header("Location: index.php");
}
?>

<h2>Nuevo usuario</h2>
<form method="POST">
    Nombre: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    <button name="save">Guardar</button>
</form>

<br>
<a href="index.php">Volver</a>