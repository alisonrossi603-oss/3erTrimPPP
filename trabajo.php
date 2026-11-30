<?php
// Procesamiento del formulario en PHP
$mensaje_estado = "";
$tipo_alerta = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar_turno'])) {
    $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $telefono = htmlspecialchars(trim($_POST['telefono'] ?? ''));
    $moto = htmlspecialchars(trim($_POST['moto'] ?? ''));
    $servicio = htmlspecialchars(trim($_POST['servicio'] ?? ''));
    $fecha = htmlspecialchars(trim($_POST['fecha'] ?? ''));
    $detalle = htmlspecialchars(trim($_POST['detalle'] ?? ''));

    if (!empty($nombre) && !empty($telefono) && !empty($servicio)) {
        // Aquí puedes configurar mail() o guardar en base de datos
        // $destinatario = "contacto@zampedrimotomecanica.com";
        // $asunto = "Nuevo Turno Web - $nombre ($servicio)";
        // mail($destinatario, $asunto, "Moto: $moto | Fecha: $fecha | Tel: $telefono | Detalle: $detalle");

        $mensaje_estado = "¡Turno registrado con éxito, <strong>$nombre</strong>! Te contactaremos al <strong>$telefono</strong> para confirmar tu cita de <strong>$servicio</strong>.";
        $tipo_alerta = "success";
    } else {
        $mensaje_estado = "Por favor, completa todos los campos obligatorios.";
        $tipo_alerta = "danger";
    }
}
?>

    <?php if (!empty($mensaje_estado)): ?>
    <div class="container mt-3">
        <div class="alert alert-<?php echo $tipo_alerta; ?> alert-dismissible fade show shadow" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?php echo $mensaje_estado; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    </div>
    <?php endif; ?>
