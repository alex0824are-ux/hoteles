<?php
// ==========================
//  CONFIGURACIÓN INICIAL
// ==========================
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Zona horaria correcta (evita errores de fecha)
date_default_timezone_set('America/Lima');

// Verificar que se recibió el ID
if (!isset($_GET['habitacion_id'])) {
    die("Error: ID de habitación no especificado.");
}

$habitacion_id = intval($_GET['habitacion_id']);

// ==========================
//  OBTENER DATOS DEL CLIENTE Y HABITACIÓN
// ==========================
$sql = "SELECT 
            h.numero_habitacion,
            h.precio,
            c.nombres,
            c.apellidos,
            c.dni,
            ch.metodo_pago,
            ch.fecha_inicio,
            ch.fecha_fin
        FROM cliente_habitacion ch
        INNER JOIN habitaciones h ON ch.habitacion_id = h.id
        INNER JOIN clientes c ON ch.cliente_id = c.id
        WHERE ch.habitacion_id = $habitacion_id
        LIMIT 1";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Error: No se encontraron datos de la habitación.");
}

$data = $result->fetch_assoc();

// ==========================
//  DATOS DEL CLIENTE Y HOTEL
// ==========================
$cliente_nombre = $data['nombres'] . ' ' . $data['apellidos'];
$cliente_dni = $data['dni'];
$numero_habitacion = $data['numero_habitacion'];
$precio = floatval($data['precio']);
$metodo_pago = ucfirst($data['metodo_pago']);
$fecha_emision = date("Y-m-d"); // Fecha actual obligatoria por SUNAT

// ==========================
//  CONFIGURACIÓN DE NUBEFACT
// ==========================
$ruta = "https://api.nubefact.com/api/v1/2b475822-4698-4673-bd5d-5580b728e379";
$token = "6285aa3ba9f3406186b4d42417db0834c947b335e6244ff8ac62064048b1c320";

// ==========================
//  DATOS DEL DOCUMENTO
// ==========================
$igv_porcentaje = 0.10;
$valor_venta = $precio / (1 + $igv_porcentaje);
$igv = $valor_venta * $igv_porcentaje;

$documento = [
    "operacion"                  => "generar_comprobante",
    "tipo_de_comprobante"        => 2, // 2 = Boleta
    "serie"                      => "BBB1",
    "numero"                     => 0,
    "codigo_unico"               => uniqid("BOL_", true), // ✅ Nuevo campo obligatorio
    "sunat_transaction"          => 1,
    "cliente_tipo_de_documento"  => 1,
    "cliente_numero_de_documento"=> $cliente_dni,
    "cliente_denominacion"       => $cliente_nombre,
    "cliente_direccion"          => "Av. Principal 123 - Lima, Perú",
    "fecha_de_emision"           => $fecha_emision, // ✅ Fecha exacta
    "moneda"                     => 1,
    "porcentaje_de_igv"          => 10,
    "total_gravada"              => round($valor_venta, 2),
    "total_igv"                  => round($igv, 2),
    "total"                      => round($precio, 2),
    "observaciones"              => "Pago por habitación N° $numero_habitacion - Método: $metodo_pago",
    "items" => [[
        "unidad_de_medida" => "NIU",
        "descripcion" => "Alquiler de habitación N° $numero_habitacion",
        "cantidad" => 1,
        "valor_unitario" => round($valor_venta, 2),
        "precio_unitario" => round($precio, 2),
        "subtotal" => round($valor_venta, 2),
        "tipo_de_igv" => 1,
        "igv" => round($igv, 2),
        "total" => round($precio, 2),
    ]]
];

// ==========================
//  ENVÍO A NUBEFACT
// ==========================
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $ruta);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Token token=\"$token\"",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($documento));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);
curl_close($ch);

$respuesta = json_decode($result, true);

// ==========================
//  VALIDAR RESPUESTA
// ==========================
if (isset($respuesta['errors'])) {
    echo "Error al generar boleta:<br>" . $respuesta['errors'];
    exit;
}

// ==========================
//  DESCARGA AUTOMÁTICA DEL PDF
// ==========================
if (isset($respuesta['enlace_del_pdf']) && !empty($respuesta['enlace_del_pdf'])) {
    $pdfUrl = $respuesta['enlace_del_pdf'];
    $nombreArchivo = "Boleta_" . $respuesta['numero'] . ".pdf";

    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=$nombreArchivo");
    readfile($pdfUrl);
    exit;
} else {
    echo "⚠️ No se encontró el enlace del PDF en la respuesta de Nubefact.";
}
?>




