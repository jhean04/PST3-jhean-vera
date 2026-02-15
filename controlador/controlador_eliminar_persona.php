<?php
if (!empty($_GET["id"])) {
    $id = $_GET["id"];
    include "../modelo/conexion.php";

    try {
        // Iniciar transacción
        $conexion->begin_transaction();

        // 1. Verificar si la persona es jefe de familia
        $sql_check_jefe = $conexion->query("SELECT id_familia FROM familias WHERE id_jefe_familia = $id");
        if ($sql_check_jefe->num_rows > 0) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => 'ERROR',
                'message' => 'No se puede eliminar esta persona porque es jefe de familia. Primero debe reasignar el jefe de familia.'
            ];
            header("Location: ../vista/censos.php");
            exit();
        }

        // 2. Eliminar de integrantes_familia si existe
        $conexion->query("DELETE FROM integrantes_familia WHERE id_persona = $id");

        // 3. Eliminar registros relacionados en otras tablas
        $conexion->query("DELETE FROM contacto WHERE idper = $id");
        $conexion->query("DELETE FROM domicilio WHERE idper = $id");
        $conexion->query("DELETE FROM educacion WHERE idper = $id");
        $conexion->query("DELETE FROM trabajo WHERE idper = $id");
        $conexion->query("DELETE FROM votacion WHERE idper = $id");

        // 4. Eliminar cilindros de gas asociados si es jefe de familia (aunque ya verificamos que no lo es)
        $conexion->query("DELETE FROM cilindros_gas WHERE id_familia IN (SELECT id_familia FROM integrantes_familia WHERE id_persona = $id)");

        // 5. Finalmente, eliminar el registro de la tabla personas
        $sql_personas = $conexion->query("DELETE FROM personas WHERE idper = $id");

        if ($sql_personas) {
            $conexion->commit(); // Confirmar transacción
            $_SESSION['alert'] = [
                'type' => 'success',
                'title' => 'ÉXITO',
                'message' => 'Persona eliminada correctamente'
            ];
        } else {
            throw new Exception("Error al eliminar persona");
        }
    } catch (Exception $e) {
        $conexion->rollback(); // Revertir transacción en caso de error
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'ERROR',
            'message' => 'Error al eliminar persona: ' . $e->getMessage()
        ];
    }

    // Redireccionar a censos.php (el JavaScript ya maneja la notificación)
    header("Location: ../vista/censos.php");
    exit();
}
?>