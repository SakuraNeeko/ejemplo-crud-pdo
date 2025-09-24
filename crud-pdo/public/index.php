<?php include '../config/config.php'; ?>
<?php include '../includes/header.php'; ?>

<a href="crear.php">➕ Crear nuevo usuario</a>
<br><br>

<?php
$sql = "SELECT * FROM usuarios";
$stmt = $pdo->query($sql);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($usuarios as $usuario): ?>
        <tr>
            <td><?= $usuario['id'] ?></td>
            <td><?= $usuario['nombre'] ?></td>
            <td><?= $usuario['email'] ?></td>
            <td>
                <a href="editar.php?id=<?= $usuario['id'] ?>">✏️ Editar</a> |
                <a href="eliminar.php?id=<?= $usuario['id'] ?>" 
                   onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">🗑️ Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include '../includes/footer.php'; ?>
