<?php
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Client/login.php");
    exit();
}

$redirect_url = "../Client/browse.php?booking_success=true";
$error_url = "../Client/browse.php?booking_error=true";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $hall_id = mysqli_real_escape_string($conn, $_POST['hall_id']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Validate Dates
    if (empty($start_date) || empty($end_date)) {
        echo "<script>alert('Invalid dates.'); window.location.href='$error_url';</script>";
        exit();
    }

    // Check for Clashes
    $sqlCheck = "SELECT * FROM Bookings 
                 WHERE hall_id = '$hall_id' 
                 AND status NOT IN ('Rejected', 'Cancelled')
                 AND (start_date <= '$end_date' AND end_date >= '$start_date')";
    $resCheck = mysqli_query($conn, $sqlCheck);

    if (mysqli_num_rows($resCheck) > 0) {
        // Clash detected
        header("Location: ../Client/browse.php?clash_error=true");
        exit();
    }

    // Calculate Price
    $sqlPrice = "SELECT price_per_day FROM Halls WHERE hall_id = '$hall_id'";
    $resPrice = mysqli_query($conn, $sqlPrice);
    $rowPrice = mysqli_fetch_assoc($resPrice);
    $price_per_day = $rowPrice['price_per_day'];

    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $days = $end->diff($start)->days + 1;
    $total_price = $days * $price_per_day;

    // Insert Booking
    $sqlInsertBooking = "INSERT INTO Bookings (user_id, hall_id, start_date, end_date, total_price, status, paid_amount) 
                         VALUES ('$user_id', '$hall_id', '$start_date', '$end_date', '$total_price', 'Pending', '$total_price')";
    
    if (mysqli_query($conn, $sqlInsertBooking)) {
        $booking_id = mysqli_insert_id($conn);

        // Insert Payment
        $sqlInsertPayment = "INSERT INTO Payments (booking_id, user_id, payment_type, amount) 
                             VALUES ('$booking_id', '$user_id', '$payment_method', '$total_price')";
        mysqli_query($conn, $sqlInsertPayment);
    } else {
        header("Location: $error_url");
        exit();
    }
} else {
    header("Location: ../Client/browse.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Payment...</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
            flex-direction: column;
        }
        .loader {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #0d563f;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        h2 { color: #333; }
        p { color: #666; }
    </style>
</head>
<body>
    <div class="loader"></div>
    <h2>Redirecting to <?php echo htmlspecialchars($payment_method); ?> Gateway...</h2>
    <p>Please do not close this window.</p>
    <p>Processing payment of RM <?php echo number_format($total_price, 2); ?></p>

    <script>
        setTimeout(function() {
            window.location.href = "<?php echo $redirect_url; ?>";
        }, 5000);
    </script>
</body>
</html>
