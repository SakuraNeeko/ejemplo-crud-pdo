<?php include '../config/config.php'; ?>
<?php include '../includes/header.php'; ?>

<?php
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "UPDATE usuarios SET nombre=:nombre, email=:email WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nombre' => $nombre, ':email' => $email, ':id' => $id]);

    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM usuarios WHERE id=:id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Editar Usuario</h2>
<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $usuario['email'] ?>" required><br><br>
    <button type="submit">Actualizar</button>
</form>

<br>
<a href="index.php">⬅️ Volver</a>

<?php include '../includes/footer.php'; ?>
