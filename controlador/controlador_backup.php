<?php
session_start();
if (empty($_SESSION['id'])) {
    header('location:login/login.php');
    exit();
}

include "../modelo/conexion.php";

// Directorio donde se guardarán los respaldos
$backupDir = '../backups/';
if (!file_exists($backupDir)) {
    mkdir($backupDir, 0777, true);
}

// Obtener la acción a realizar
$action = isset($_GET['action']) ? $_GET['action'] : 'create';

switch ($action) {
    case 'create':
        createBackup($conexion, $backupDir);
        break;
    case 'download':
        downloadBackup($conexion);
        break;
    case 'restore':
        restoreBackup($conexion);
        break;
    case 'delete':
        deleteBackup($conexion);
        break;
    default:
        $_SESSION['error_message'] = "Acción no válida";
        header('location: ../vista/respaldoBD.php');
        exit();
}

function createBackup($conexion, $backupDir) {
    $tables = array();
    $sql = "SHOW TABLES";
    $result = $conexion->query($sql);

    while ($row = $result->fetch_row()) {
        // Excluir la tabla 'respaldos'
        if ($row[0] != 'respaldos') {
            $tables[] = $row[0];
        }
    }

    $backupContent = 'SET FOREIGN_KEY_CHECKS = 0;' . "\n\n";
    foreach ($tables as $table) {
        $backupContent .= 'DROP TABLE IF EXISTS ' . $table . ';' . "\n\n";

        $sql = "SHOW CREATE TABLE `$table`";
        $result = $conexion->query($sql);
        $row = $result->fetch_row();
        $backupContent .= $row[1] . ";\n\n";

        $sql = "SELECT * FROM `$table`";
        $result = $conexion->query($sql);
        $numFields = $result->field_count;

        while ($row = $result->fetch_row()) {
            $backupContent .= 'INSERT INTO `' . $table . '` VALUES(';
            for ($i = 0; $i < $numFields; $i++) {
                $row[$i] = addslashes($row[$i]);
                if (isset($row[$i])) {
                    $backupContent .= '"' . $row[$i] . '"';
                } else {
                    $backupContent .= '""';
                }
                if ($i < $numFields - 1) {
                    $backupContent .= ',';
                }
            }
            $backupContent .= ");\n";
        }
        $backupContent .= "\n";
    }
    $backupContent .= 'SET FOREIGN_KEY_CHECKS = 1;';

    // Guardar el archivo de respaldo
    $backupFileName = 'respaldo_' . date("d-m-Y_H-i-s") . '.sql';
    $filePath = $backupDir . $backupFileName;
    
    if (file_put_contents($filePath, $backupContent)) {
        // Guardar registro en la base de datos
        $fileSize = filesize($filePath);
        $query = "INSERT INTO respaldos (nombre, contenido, size, fecha) VALUES (?, ?, ?, NOW())";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ssi", $backupFileName, $backupFileName, $fileSize);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Respaldo creado exitosamente: $backupFileName";
        } else {
            $_SESSION['error_message'] = "Respaldo creado pero no se pudo registrar en la base de datos";
        }
    } else {
        $_SESSION['error_message'] = "Error al crear el archivo de respaldo";
    }
    
    header('location: ../vista/respaldoBD.php');
    exit();
}

function downloadBackup($conexion) {
    if (!isset($_GET['id'])) {
        $_SESSION['error_message'] = "ID de respaldo no especificado";
        header('location: ../vista/respaldoBD.php');
        exit();
    }

    $id = intval($_GET['id']);
    $query = "SELECT nombre, contenido FROM respaldos WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $_SESSION['error_message'] = "Respaldo no encontrado";
        header('location: ../vista/respaldoBD.php');
        exit();
    }

    $row = $result->fetch_assoc();
    $backupFileName = $row['nombre'];
    $filePath = '../backups/' . $backupFileName;

    if (file_exists($filePath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($filePath).'"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        $_SESSION['error_message'] = "El archivo de respaldo no existe en el servidor";
        header('location: ../vista/respaldoBD.php');
        exit();
    }
}

function restoreBackup($conexion) {
    if (!isset($_GET['id'])) {
        $_SESSION['error_message'] = "ID de respaldo no especificado";
        header('location: ../vista/respaldoBD.php');
        exit();
    }

    $id = intval($_GET['id']);
    $query = "SELECT nombre, contenido FROM respaldos WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $_SESSION['error_message'] = "Respaldo no encontrado";
        header('location: ../vista/respaldoBD.php');
        exit();
    }

    $row = $result->fetch_assoc();
    $backupFileName = $row['nombre'];
    $filePath = '../backups/' . $backupFileName;

    if (!file_exists($filePath)) {
        $_SESSION['error_message'] = "El archivo de respaldo no existe en el servidor";
        header('location: ../vista/respaldoBD.php');
        exit();
    }

    // Leer el contenido del archivo SQL
    $sql = file_get_contents($filePath);

    // Desactivar verificación de claves foráneas temporalmente
    $conexion->query('SET FOREIGN_KEY_CHECKS = 0');

    // Ejecutar las consultas SQL
    if ($conexion->multi_query($sql)) {
        do {
            // Vaciar los resultados
            if ($result = $conexion->store_result()) {
                $result->free();
            }
        } while ($conexion->more_results() && $conexion->next_result());

        // Reactivar verificación de claves foráneas
        $conexion->query('SET FOREIGN_KEY_CHECKS = 1');

        $_SESSION['success_message'] = "Base de datos restaurada exitosamente desde: $backupFileName";
    } else {
        $_SESSION['error_message'] = "Error al restaurar la base de datos: " . $conexion->error;
    }

    header('location: ../vista/respaldoBD.php');
    exit();
}

function deleteBackup($conexion) {
    if (!isset($_GET['id'])) {
        $_SESSION['error_message'] = "ID de respaldo no especificado";
        header('location: ../vista/respaldoBD.php');
        exit();
    }

    $id = intval($_GET['id']);
    $query = "SELECT nombre, contenido FROM respaldos WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $_SESSION['error_message'] = "Respaldo no encontrado";
        header('location: ../vista/respaldoBD.php');
        exit();
    }

    $row = $result->fetch_assoc();
    $backupFileName = $row['nombre'];
    $filePath = '../backups/' . $backupFileName;

    // Eliminar el archivo físico
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    // Eliminar el registro de la base de datos
    $deleteQuery = "DELETE FROM respaldos WHERE id = ?";
    $deleteStmt = $conexion->prepare($deleteQuery);
    $deleteStmt->bind_param("i", $id);
    
    if ($deleteStmt->execute()) {
        $_SESSION['success_message'] = "Respaldo eliminado exitosamente: $backupFileName";
    } else {
        $_SESSION['error_message'] = "Error al eliminar el registro del respaldo";
    }

    header('location: ../vista/respaldoBD.php');
    exit();
}
?>