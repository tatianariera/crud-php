<?php
include "db.php";
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
}

?>

<h2>Editar usuario</h2>
<form method="POST">
    Nombre: <input type="text" name="name" value="<?php echo $row['name']; ?>"> <br><br>
    Email: <input type="text" name="email" value="<?php echo $row['email']; ?>"> <br><br>
    <button name="update">Actualizar</button>
</form>

<br>
<a href="index.php">Volver</a>