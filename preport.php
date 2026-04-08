<?php
require_once('tcpdf/tcpdf.php');

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shop_db";

// Create a new PDF instance
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('Database PDF Report using TCPDF');
$pdf->SetSubject('Generating PDF Report from Database using TCPDF');
$pdf->SetKeywords('TCPDF, PDF, report, database, PHP');

// Add a page
$pdf->AddPage();

// Connect to the database
$mysqli = new mysqli($servername, $username, $password, $dbname);
if ($mysqli->connect_error) {
    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// Query to fetch data from the database
$query = "SELECT * FROM orders";
$result = $mysqli->query($query);

// Set font
$pdf->SetFont('times', '', 15);

// Add table headers
$pdf->Cell(20, 20, 'ORDER-ID', 1);

$pdf->Cell(20, 20, 'Name', 1);
$pdf->Cell(20, 20, 'PH NO.', 1);

$pdf->Cell(20, 20, 'PAYMENT', 1);
$pdf->Cell(20, 20, 'ADDRESS', 1);
$pdf->Cell(20, 20, 'TOTAL PRICE', 1);
$pdf->Cell(20, 20, 'PLACED ON', 1);
$pdf->Ln();

// Loop through the data and add it to the PDF
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(20, 20, $row['id'], 1);
    
    $pdf->Cell(20, 20, $row['name'], 1);
    $pdf->Cell(20, 20, $row['number'], 1);
    
    $pdf->Cell(20, 20, $row['method'], 1);
    $pdf->Cell(20, 20, $row['address'], 1);
    $pdf->Cell(20, 20, $row['total_price'], 1);
    $pdf->Cell(20, 20, $row['placed_on'], 1);
    $pdf->Ln();
}

// Close database connection
$mysqli->close();

// Output the PDF as a download
$pdf->Output('database_report.pdf', 'D');
?>
