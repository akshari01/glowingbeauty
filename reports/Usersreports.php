<?php
require('fpdf.php');

class PDF extends FPDF {
    // Page header
    function Header() {
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Title
        $this->Cell(0, 10, 'Users Information', 0, 1, 'C');
        // Line break
        $this->Ln(10);
    }

    // Load data
    function LoadData($file) {
        // Read file lines
        $lines = file($file);
        $data = array();
        foreach ($lines as $line) {
            $data[] = explode(',', trim($line));
        }
        return $data;
    }

    // Table
    function UsersTable($header, $data) {
        // Set font size to 10
        $this->SetFont('Arial', '', 10);

        // Header
        foreach ($header as $col) {
            $this->Cell(40, 10, $col, 1);
        }
        $this->Ln();
        // Data
        foreach ($data as $row) {
            foreach ($row as $col) {
                $this->Cell(40, 10, $col, 1);
            }
            $this->Ln();
        }
    }
}

// Connect to database
$servername = "localhost";
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "glowing_beauty"; // Your MySQL database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

// Initialize PDF
$pdf = new PDF('L');
$pdf->AddPage();

// Table header
$header = array('ID', 'Role', 'Name', 'Position', 'Salary', 'Email',  'Number');

// Table data
$data = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = array($row["id"], $row["role"], $row["name"], $row["position"], $row["salary"], $row["email"], $row["number"]);
    }
}

// Output table
$pdf->UsersTable($header, $data);

// Output PDF
$pdf->Output();
$conn->close();
?>
