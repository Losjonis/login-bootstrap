<h1>Mensajes</h1>

<table>
    <tr>
        <th>Nombre</th>
        <th>Email</th>
        <th>Asuntos</th>
        <th>Mensajes</th>
    </tr>
    <?php foreach($mensajes as $mensaje): ?>
    <tr class="<?= $mensaje['visto'] ? 'table-success' : '' ?>">
        <td><?= htmlspecialchars($mensaje['Nombre_completo']) ?></td>
        <td><?= $mensaje['email'] ?></td>
        <td><?= $mensaje['asunto'] ?></td>
        <td><?= $mensaje['mensaje'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>