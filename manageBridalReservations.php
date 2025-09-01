<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body>
<?php include 'app/layouts/navbar.php';?>
<?php 

require_once('tcpdf/tcpdf.php');

if(isset($_GET['action'])){
    $id = $_GET['bridalreservations'];
    
    $sql = "DELETE FROM `bridalreservations` WHERE `bridalreservations`.`id` = $id";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("done");
        redirect("manageBridalReservations.php");
    } else {
        alert("Query Failed");
        redirect("manageBridalReservations.php");
    }
}

if(isset($_POST['generate_report'])) {
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    
    $pdf->SetCreator('Glowing Beauty');
    $pdf->SetAuthor('Glowing Beauty');
    $pdf->SetTitle('Bridal Reservation Report');
    $pdf->SetSubject('Bridal Reservation Report');
    $pdf->SetKeywords('Bridal, Reservation, Report');

    $pdf->AddPage();

    $pdf->SetFont('helvetica', 'B', 16);

    $pdf->Cell(0, 10, 'Bridal Reservations Report', 0, 1, 'C');

    $pdf->Ln(10);

    $reservations = fetchBridalReservations();
    foreach($reservations as $reservation) {
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 10, 'Name: ' . $reservation['name'], 0, 1);
        $pdf->Cell(0, 10, 'Email: ' . $reservation['email'], 0, 1);
        $pdf->Cell(0, 10, 'Date Time: ' . $reservation['datetime'], 0, 1);
        $pdf->Cell(0, 10, 'No Bridesmaid: ' . $reservation['noBridesmaid'], 0, 1);
        $pdf->Cell(0, 10, 'Skin Care Need: ' . $reservation['needskin'], 0, 1);
        $pdf->Ln(5);
    }
    ob_end_clean();
    $pdf->Output('Bridal_Reservation_Report.pdf', 'D');
}

?>

<div class="container mx-auto">
    <center><h1>Manage Bridal Reservation</h1></center>
    <form method="post">
        <button type="submit" name="generate_report" class="btn btn-primary">Generate Reservation Report</button>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Date Time</th>
            <th scope="col">No bridals</th>
            <th scope="col">Skin Care Need</th>
            <th scope="col">Action </th>
            </tr>
        </thead>
        <tbody>
        <?php 
            $i = 0;
            foreach(fetchBridalReservations() as $reservation) {
                $i++;
            ?>
            <tr>
                <th scope="row"><?=$i;?></th>
                <td><?=$reservation['name'];?></td>
                <td><?=$reservation['email'];?></td>
                <td><?=$reservation['datetime'];?></td>
                <td><?=$reservation['noBridesmaid'];?></td>
                <td><?=$reservation['needskin'];?></td>
                <td><a href="manageBridalReservations.php?action=true&bridalreservations=<?=$reservation['id'];?>"><button type="button" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> Delete</button></a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2024 Glowing Beauty</p>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
