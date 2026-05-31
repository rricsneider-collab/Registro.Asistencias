<?php
header('Content-Type: application/json');

$host     = 'localhost';
$db_name  = 'bd_victorino_registro';
$username = 'root'; 
$password = '';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Fallo de conexión: " . $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nombres          = $_POST['nombres'] ?? '';
    $apellidos        = $_POST['apellidos'] ?? '';
    $cedula           = intval($_POST['cedula'] ?? 0);
    $telefono         = $_POST['telefono'] ?? '';
    $correo           = $_POST['correo'] ?? null;
    $sexo             = $_POST['sexo'] ?? '';
    $residencia       = $_POST['residencia'] ?? '';
    $direccion        = $_POST['direccion'] ?? null;
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
    $fecha_ingreso    = $_POST['fecha_ingreso'] ?? '';
    $hora_entrada     = $_POST['hora_entrada'] ?? '';
    $hora_salida      = !empty($_POST['hora_salida']) ? $_POST['hora_salida'] : null;
    
    $fecha_asistencia = date('Y-m-m'); 
    $id_area_visita   = 1; // ID correspondiente a 'Alfabetización' en la tabla areas

    if (empty($cedula) || empty($nombres) || empty($apellidos)) {
        echo json_encode(["status" => "error", "message" => "Campos obligatorios vacíos."]);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $stmtCheck = $pdo->prepare("SELECT cedula FROM usuarios WHERE cedula = ?");
        $stmtCheck->execute([$cedula]);
        
        if ($stmtCheck->rowCount() == 0) {
            $sqlUser = "INSERT INTO usuarios (cedula, nombres, apellidos, telefono, correo, sexo, residencia, direccion, fecha_nacimiento, fecha_ingreso) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtUser = $pdo->prepare($sqlUser);
            $stmtUser->execute([
                $cedula, $nombres, $apellidos, $telefono, $correo, 
                $sexo, $residencia, $direccion, $fecha_nacimiento, $fecha_ingreso
            ]);
        }

        $sqlRegistro = "INSERT INTO registros (cedula_usuario, id_area_visita, fecha_asistencia, hora_entrada, hora_salida) 
                        VALUES (?, ?, ?, ?, ?)";
        $stmtReg = $pdo->prepare($sqlRegistro);
        $stmtReg->execute([$cedula, $id_area_visita, $fecha_asistencia, $hora_entrada, $hora_salida]);

        $pdo->commit();

        echo json_encode(["status" => "success", "message" => "Registro procesado correctamente."]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(["status" => "error", "message" => "Error al guardar: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido."]);
}
?>