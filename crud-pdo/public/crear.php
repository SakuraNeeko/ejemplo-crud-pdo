<?php include '../config/config.php'; ?>
<?php include '../includes/header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nombre' => $nombre, ':email' => $email]);

    header("Location: index.php");
    exit;
}
?>

<h2>Crear Usuario</h2>
<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <button type="submit">Guardar</button>
</form>

<br>
<a href="index.php">⬅️ Volver</a>

<?php include '../includes/footer.php'; ?>
