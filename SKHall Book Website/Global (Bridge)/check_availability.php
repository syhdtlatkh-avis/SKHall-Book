<?php
include("db_connect.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hall_id = mysqli_real_escape_string($conn, $_POST['hall_id']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);

    $sqlCheck = "SELECT * FROM Bookings 
                 WHERE hall_id = '$hall_id' 
                 AND status NOT IN ('Rejected', 'Cancelled')
                 AND (start_date <= '$end_date' AND end_date >= '$start_date')";
    $resCheck = mysqli_query($conn, $sqlCheck);

    if (mysqli_num_rows($resCheck) > 0) {
        echo json_encode(['status' => 'clash']);
    } else {
        echo json_encode(['status' => 'available']);
    }
}
?>