<?php
require '../modelo/conexion.php';

$id_familia = $_GET['id_familia'] ?? 0;

$sql_cilindros = "SELECT * FROM cilindros_gas 
                 WHERE id_familia = $id_familia
                 ORDER BY fecha_asignacion DESC";
$result_cilindros = $conexion->query($sql_cilindros);

if ($result_cilindros->num_rows > 0):
    while($cilindro = $result_cilindros->fetch_assoc()):
?>
<tr>
    <td>
        <span class="badge-cilindro">
            <i class="bi bi-gas-cylinder"></i> <?= ucfirst($cilindro['tipo_cilindro']) ?>
        </span>
    </td>
    <td><?= date('d/m/Y', strtotime($cilindro['fecha_asignacion'])) ?></td>
    <td><?= $cilindro['observaciones'] ?: '<span class="text-muted">Ninguna</span>' ?></td>
    <td class="text-center">
        <button class="btn btn-sm btn-outline-danger" 
                onclick="confirmarEliminacion(<?= $cilindro['id_cilindro'] ?>)">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>
<?php
    endwhile;
else:
?>
<tr>
    <td colspan="4" class="text-center py-4">
        <div class="empty-state">
            <i class="bi bi-gas-cylinder" style="font-size: 3rem;"></i>
            <h4 class="mt-3">No hay cilindros asignados</h4>
            <p class="text-muted">Asigne un cilindro usando el formulario superior</p>
        </div>
    </td>
</tr>
<?php
endif;

$conexion->close();
?>