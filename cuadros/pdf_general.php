<?php
require "conexion.php";
require "fpdf/fpdf.php"; // Asegúrate de tener la carpeta fpdf

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Listado General de Usuarios'), 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, utf8_decode('DNI'), 1);
$pdf->Cell(80, 10, utf8_decode('Nombre'), 1);
$pdf->Cell(50, 10, utf8_decode('Tipo de Usuario'), 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
$sql = "SELECT * FROM usuario ORDER BY DNI ASC";
$result = $mysqli->query($sql);
while ($row = $result->fetch_assoc()) {
    $tipo = ($row['tipo_usuario'] == 1) ? 'Administrador' : 'Estándar';
    $pdf->Cell(40, 10, $row['DNI'], 1);
    $pdf->Cell(80, 10, utf8_decode($row['nombre']), 1);
    $pdf->Cell(50, 10, utf8_decode($tipo), 1);
    $pdf->Ln();
}
$pdf->Output();
