<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $_POST['cedula'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $residencia = $_POST['residencia'];
    $direccion = $_POST['direccion'];
    $id_area = $_POST['area']; // Ahora el select debe pasar el ID de la tabla áreas
    $hora_entrada = $_POST['hora_entrada'];
    $hora_salida = !empty($_POST['hora_salida']) ? $_POST['hora_salida'] : null;
    $fecha_actual = date('Y-m-d');

    try {
        $pdo->beginTransaction();

        // 1. Verificar o insertar el usuario
        $stmtUser = $pdo->prepare("SELECT cedula FROM usuarios WHERE cedula = ?");
        $stmtUser->execute([$cedula]);
        if (!$stmtUser->fetch()) {
            $sqlInsUser = "INSERT INTO usuarios (cedula, nombres, apellidos, telefono, correo, residencia, direccion) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $pdo->prepare($sqlInsUser)->execute([$cedula, $nombres, $apellidos, $telefono, $correo, $residencia, $direccion]);
        }

        // 2. Insertar el registro de la visita
        $sqlInsReg = "INSERT INTO registros (cedula_usuario, id_area_visita, fecha, hora_entrada, hora_salida) VALUES (?, ?, ?, ?, ?)";
        $pdo->prepare($sqlInsReg)->execute([$cedula, $id_area, $fecha_actual, $hora_entrada, $hora_salida]);

        $pdo->commit();
        echo json_encode(["status" => "success", "message" => "Registro guardado exitosamente"]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>