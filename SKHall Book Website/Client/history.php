<?php
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

// Check login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch Bookings
$sql = "SELECT b.*, h.hall_name, h.price_per_day, h.address, v.company_name, v.owner_name, v.phone_number 
        FROM Bookings b 
        JOIN Halls h ON b.hall_id = h.hall_id 
        JOIN Vendors v ON h.vendor_id = v.vendor_id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKHall - My History</title>
    <link rel="stylesheet" href="Style/history.css">
</head>
<body>

    <div class="history-container">

        <div class="history-header">
            <a href="javascript:history.back()" class="back-btn">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                Back
            </a>
            <span class="page-title">My History</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Hall Name</th>
                        <th>Vendor</th>
                        <th>Price/Day</th>
                        <th>Address</th>
                        <th>Owner</th>
                        <th>Phone</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        $counter = 1;
                        while($row = $result->fetch_assoc()) {
                            $statusClass = 'status-' . strtolower($row['status']);
                            $formattedPhone = substr($row['phone_number'], 0, 3) . "-" . trim(chunk_split(substr($row['phone_number'], 3), 4, " "));
                            $formattedDate = date("d-M-y h:i A", strtotime($row['created_at']));
                            ?>
                            <tr class="data-row">
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo htmlspecialchars($row['hall_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                                <td>RM <?php echo $row['price_per_day']; ?></td>
                                <td><?php echo htmlspecialchars($row['address']); ?></td>
                                <td><?php echo htmlspecialchars($row['owner_name']); ?></td>
                                <td><?php echo $formattedPhone; ?></td>
                                <td><?php echo htmlspecialchars($row['start_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['end_date']); ?></td>
                                <td>RM <?php echo $row['total_price']; ?></td>
                                <td>
                                    <span class="status-badge <?php echo $statusClass; ?>"><?php echo $row['status']; ?></span>
                                    <?php if ($row['status'] == 'Rejected' && !empty($row['decline_reason'])) { ?>
                                        <button class="view-reason-btn">
                                            Reason: <svg xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 -960 960 960" width="18px" fill="currentColor"><path d="M480-345 240-585l56-56 184 184 184-184 56 56-240 240Z"/></svg>
                                        </button>
                                    <?php } ?>
                                </td>
                                <td><?php echo $formattedDate; ?></td>
                            </tr>
                            <!-- Invisible Reserve Row for Decline Reason -->
                            <tr class="decline-row" style="display: none;">
                                <td colspan="12">
                                    <?php 
                                    if($row['status'] == 'Rejected' && !empty($row['decline_reason'])) {
                                        echo "<strong>Rejection Reason:</strong> " . htmlspecialchars($row['decline_reason']);
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="12" style="text-align:center; padding: 20px;">No booking history found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

    <script>
        document.querySelectorAll('.view-reason-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const row = btn.closest('tr');
                const nextRow = row.nextElementSibling;
                if (nextRow && nextRow.classList.contains('decline-row')) {
                    const isHidden = nextRow.style.display === 'none' || nextRow.style.display === '';
                    nextRow.style.display = isHidden ? 'table-row' : 'none';
                    btn.classList.toggle('active', isHidden);
                }
            });
        });
    </script>

</body>
</html>