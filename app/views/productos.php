

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h1>Listado de productos</h1>

    <a href="index.php?accion=crear">Nuevo producto</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categpria</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>

        <?php foreach (($productos ?? []) as $fila) : ?>
            <tr>
                <td><?= $fila["id"] ?></td>
                <td><?= $fila["nombre"] ?></td>
                <td><?= $fila["categoria"] ?></td>
                <td><?= $fila["precio"] ?></td>
                <td><?= $fila["stock"] ?></td>
                <td>
            <a href="index.php?accion=editar&id=<?= $fila["id"] ?>">Editar</a>
            <a href="index.php?accion=eliminar&id=<?= $fila["id"] ?>" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
        </td>
            </tr>
            <?php endforeach; ?>
    </table>
</body>
</html>