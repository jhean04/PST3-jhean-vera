<?php
session_start();

include '../modelo/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idper = $_POST['txtid'];
    
    // Recoger todos los datos del formulario
    $nombre = trim($_POST['txtnombre']);
    $apellido = trim($_POST['txtapellido']);
    $cedula = $_POST['txtcedula'];
    $genero = $_POST['txtgenero'];
    $fechaN = $_POST['txtfechaN'];
    $nacionalidad = $_POST['txtnacionalidad'];
    $discapacidad = $_POST['txtdiscapacidad'];
    $parentesco = $_POST['parentesco'];
    $telefono = $_POST['txttelefono'];
    $correo_contacto = $_POST['txtcorreo_contacto'];
    $num_casa = $_POST['txtnum_casa'];
    $centro_votacion = $_POST['txtcentro_votacion'];
    $grado_instruccion = $_POST['txtgrado_instruccion'];
    $ocupacion = $_POST['txtocupacion'];
    $lugar_trabajo = $_POST['txtlugar_trabajo'];
    $carnet = $_POST['txtcarnet'];
    $serial = $_POST['txtserial'];
    $codigo = $_POST['txtcodigo'];
    $beneficios = $_POST['txtbeneficios'];
    $id_familia = isset($_POST['id_familia']) ? $_POST['id_familia'] : null;
    $nueva_familia_nombre = isset($_POST['nueva_familia_nombre']) ? trim($_POST['nueva_familia_nombre']) : null;
    $nueva_familia_direccion = isset($_POST['nueva_familia_direccion']) ? trim($_POST['nueva_familia_direccion']) : null;
    $familia_eliminada = isset($_POST['familia_eliminada']);

    try {
        mysqli_begin_transaction($conexion);
        
        // 1. Verificar si se está creando una nueva familia
        if ($parentesco == 'Jefe' && $nueva_familia_nombre) {
            // Validar nombre de familia
            if (empty($nueva_familia_nombre)) {
                throw new Exception("Debe proporcionar un nombre para la nueva familia");
            }
            
            // Verificar si ya existe una familia con ese nombre
            $sql_check = "SELECT id_familia FROM familias WHERE nombre_familia = ?";
            $stmt_check = mysqli_prepare($conexion, $sql_check);
            mysqli_stmt_bind_param($stmt_check, "s", $nueva_familia_nombre);
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            
            if (mysqli_stmt_num_rows($stmt_check) > 0) {
                throw new Exception("Ya existe una familia con ese nombre");
            }
            
            // Crear nueva familia
            $sql_familia = "INSERT INTO familias (nombre_familia, id_jefe_familia) 
                           VALUES (?, ?)";
            $stmt_familia = mysqli_prepare($conexion, $sql_familia);
            mysqli_stmt_bind_param($stmt_familia, "si", $nueva_familia_nombre, $idper);
            
            if (!mysqli_stmt_execute($stmt_familia)) {
                throw new Exception("Error al crear familia: " . mysqli_error($conexion));
            }
            
            $id_familia = mysqli_insert_id($conexion);
            
            // Marcar como jefe en la tabla personas
            $parentesco = 'Jefe';
        }
        
        // 2. Actualizar persona
        $sql_persona = "UPDATE personas SET nombre=?, apellido=?, cedula=?, genero=?, 
                       fechaN=?, nacionalidad=?, discapacidad=?, parentesco=? WHERE idper=?";
        $stmt_persona = mysqli_prepare($conexion, $sql_persona);
        mysqli_stmt_bind_param($stmt_persona, "ssssssssi", $nombre, $apellido, $cedula, 
                             $genero, $fechaN, $nacionalidad, $discapacidad, $parentesco, $idper);
        
        if(!mysqli_stmt_execute($stmt_persona)) {
            throw new Exception("Error al actualizar persona: " . mysqli_error($conexion));
        }
        
        // 3. Actualizar contacto
        $sql_contacto = "UPDATE contacto SET telefono=?, correo=? WHERE idper=?";
        $stmt_contacto = mysqli_prepare($conexion, $sql_contacto);
        mysqli_stmt_bind_param($stmt_contacto, "ssi", $telefono, $correo_contacto, $idper);
        mysqli_stmt_execute($stmt_contacto);
        
        // 4. Actualizar domicilio
        $sql_domicilio = "UPDATE domicilio SET num_casa=?, centro_votacion=? WHERE idper=?";
        $stmt_domicilio = mysqli_prepare($conexion, $sql_domicilio);
        mysqli_stmt_bind_param($stmt_domicilio, "ssi", $num_casa, $centro_votacion, $idper);
        mysqli_stmt_execute($stmt_domicilio);
        
        // 5. Actualizar educación
        $sql_educacion = "UPDATE educacion SET grado_instruccion=? WHERE idper=?";
        $stmt_educacion = mysqli_prepare($conexion, $sql_educacion);
        mysqli_stmt_bind_param($stmt_educacion, "si", $grado_instruccion, $idper);
        mysqli_stmt_execute($stmt_educacion);
        
        // 6. Actualizar trabajo
        $sql_trabajo = "UPDATE trabajo SET ocupacion=?, lugar_trabajo=? WHERE idper=?";
        $stmt_trabajo = mysqli_prepare($conexion, $sql_trabajo);
        mysqli_stmt_bind_param($stmt_trabajo, "ssi", $ocupacion, $lugar_trabajo, $idper);
        mysqli_stmt_execute($stmt_trabajo);
        
        // 7. Actualizar votación
        $sql_votacion = "UPDATE votacion SET carnet=?, serial=?, codigo=?, beneficios=? WHERE idper=?";
        $stmt_votacion = mysqli_prepare($conexion, $sql_votacion);
        mysqli_stmt_bind_param($stmt_votacion, "ssssi", $carnet, $serial, $codigo, $beneficios, $idper);
        mysqli_stmt_execute($stmt_votacion);
        
        // 8. Manejar familia - Lógica mejorada
        if ($parentesco == 'Jefe') {
            // Verificar si ya es jefe de otra familia
            $sql_check_jefe = "SELECT id_familia FROM familias WHERE id_jefe_familia = ? AND id_familia != ?";
            $stmt_check_jefe = mysqli_prepare($conexion, $sql_check_jefe);
            mysqli_stmt_bind_param($stmt_check_jefe, "ii", $idper, $id_familia);
            mysqli_stmt_execute($stmt_check_jefe);
            mysqli_stmt_store_result($stmt_check_jefe);
            
            if (mysqli_stmt_num_rows($stmt_check_jefe) > 0) {
                throw new Exception("Esta persona ya es jefe de otra familia");
            }
            
            // Actualizar la familia con el nuevo jefe
            if ($id_familia) {
                $sql_update_familia = "UPDATE familias SET id_jefe_familia = ? WHERE id_familia = ?";
                $stmt_update_familia = mysqli_prepare($conexion, $sql_update_familia);
                mysqli_stmt_bind_param($stmt_update_familia, "ii", $idper, $id_familia);
                mysqli_stmt_execute($stmt_update_familia);
            }
        }
        
        // 9. Manejar integrantes de familia
        if ($id_familia) {
            // Verificar si la familia existe
            $sql_check_familia = "SELECT id_familia FROM familias WHERE id_familia = ?";
            $stmt_check_familia = mysqli_prepare($conexion, $sql_check_familia);
            mysqli_stmt_bind_param($stmt_check_familia, "i", $id_familia);
            mysqli_stmt_execute($stmt_check_familia);
            mysqli_stmt_store_result($stmt_check_familia);
            
            if (mysqli_stmt_num_rows($stmt_check_familia) == 0) {
                throw new Exception("La familia seleccionada no existe");
            }
            
            // Eliminar relaciones anteriores si la familia fue eliminada
            if ($familia_eliminada) {
                $sql_delete = "DELETE FROM integrantes_familia WHERE id_persona = ?";
                $stmt_delete = mysqli_prepare($conexion, $sql_delete);
                mysqli_stmt_bind_param($stmt_delete, "i", $idper);
                mysqli_stmt_execute($stmt_delete);
            }
            
            // Insertar o actualizar relación
            $es_jefe = ($parentesco == 'Jefe') ? 1 : 0;
            
            $sql_integrante = "INSERT INTO integrantes_familia 
                              (id_familia, id_persona, parentesco, es_jefe) 
                              VALUES (?, ?, ?, ?)
                              ON DUPLICATE KEY UPDATE 
                              id_familia = VALUES(id_familia), 
                              parentesco = VALUES(parentesco), 
                              es_jefe = VALUES(es_jefe)";
            
            $stmt_integrante = mysqli_prepare($conexion, $sql_integrante);
            mysqli_stmt_bind_param($stmt_integrante, "iisi", $id_familia, $idper, $parentesco, $es_jefe);
            mysqli_stmt_execute($stmt_integrante);
        } else {
            // Si no se seleccionó familia, eliminar relación si existe
            $sql_delete = "DELETE FROM integrantes_familia WHERE id_persona = ?";
            $stmt_delete = mysqli_prepare($conexion, $sql_delete);
            mysqli_stmt_bind_param($stmt_delete, "i", $idper);
            mysqli_stmt_execute($stmt_delete);
            
            // Si era jefe, quitar de la familia
            if ($parentesco == 'Jefe') {
                $sql_update_familia = "UPDATE familias SET id_jefe_familia = NULL WHERE id_jefe_familia = ?";
                $stmt_update_familia = mysqli_prepare($conexion, $sql_update_familia);
                mysqli_stmt_bind_param($stmt_update_familia, "i", $idper);
                mysqli_stmt_execute($stmt_update_familia);
            }
        }
        
        mysqli_commit($conexion);
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Éxito',
            'message' => 'Los datos se actualizaron correctamente.'
        ];
        
    } catch (Exception $e) {
        mysqli_rollback($conexion);
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Error',
            'message' => 'Error al actualizar: ' . $e->getMessage()
        ];
    }
    
    header("Location: ../vista/editar_personas.php?id=$idper");
    exit();
} else {
    $_SESSION['alert'] = [
        'type' => 'error',
        'title' => 'Error',
        'message' => 'Método no permitido'
    ];
    header("Location: ../vista/censos.php");
    exit();
}
?>