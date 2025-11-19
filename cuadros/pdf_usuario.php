<?php
require "conexion.php";
require "fpdf/fpdf.php";

if (!isset($_GET['DNI'])) {
    die("Falta el parámetro DNI");
}

$DNI = $_GET['DNI'];
$sql = "SELECT * FROM usuario WHERE DNI = '$DNI'";
$result = $mysqli->query($sql);

if ($result->num_rows == 0) {
    die("Usuario no encontrado");
}

$row = $result->fetch_assoc();
$tipo = ($row['tipo_usuario'] == 1) ? 'Administrador' : 'Estándar';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Ficha del Usuario'), 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', '', 14);
$pdf->Cell(50, 10, 'DNI:', 0);
$pdf->Cell(0, 10, $row['DNI'], 0, 1);

$pdf->Cell(50, 10, utf8_decode('Nombre:'), 0);
$pdf->Cell(0, 10, utf8_decode($row['nombre']), 0, 1);

$pdf->Cell(50, 10, utf8_decode('Tipo de Usuario:'), 0);
$pdf->Cell(0, 10, utf8_decode($tipo), 0, 1);

$pdf->Output();
