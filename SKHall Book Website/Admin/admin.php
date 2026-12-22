<?php
// Main Admin Dashboard Controller.
// Connects to the database to fetch and display overview statistics, recent activities, and financial summaries.
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

$admin_name_raw = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : "Admin";
$admin_name = ucfirst(preg_replace('/\.admin$/', '', $admin_name_raw));

// --- Dashboard Logic ---

// 1. Fetch Stats
// Retrieves counts for pending bookings, total halls, and registered users for the top stats bar.
$pending_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM Bookings WHERE status = 'Pending'");
$pending_count = ($pending_res) ? mysqli_fetch_assoc($pending_res)['count'] : 0;

$hall_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM Halls");
$hall_count = ($hall_res) ? mysqli_fetch_assoc($hall_res)['count'] : 0;

$user_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM Users");
$user_count = ($user_res) ? mysqli_fetch_assoc($user_res)['count'] : 0;

// 2. Fetch Recent Bookings (Limit 5)
// Retrieves the 5 most recent bookings to display in the 'Recent Bookings' widget.
$recent_sql = "SELECT b.booking_id, u.username, h.hall_name, b.status 
               FROM Bookings b 
               JOIN Users u ON b.user_id = u.user_id 
               JOIN Halls h ON b.hall_id = h.hall_id 
               ORDER BY b.created_at DESC LIMIT 5";
$recent_res = mysqli_query($conn, $recent_sql);

// 3. Fetch Top Performing Halls (Approved bookings count)
// Identifies the top 5 halls based on the number of approved bookings for the 'Top Performing Halls' widget.
$top_hall_sql = "SELECT h.hall_name, COUNT(b.booking_id) as count FROM Bookings b JOIN Halls h ON b.hall_id = h.hall_id WHERE b.status = 'Approved' GROUP BY h.hall_id ORDER BY count DESC LIMIT 5";
$top_hall_res = mysqli_query($conn, $top_hall_sql);

// 4. Fetch Revenue Stats
// Calculates total revenue from all approved bookings and revenue for the current month.
$revenue_sql = "SELECT SUM(total_price) as total FROM Bookings WHERE status = 'Approved'";
$revenue_res = mysqli_query($conn, $revenue_sql);
$total_revenue = ($revenue_res) ? mysqli_fetch_assoc($revenue_res)['total'] : 0;

$current_month = date('Y-m');
$month_revenue_sql = "SELECT SUM(total_price) as total FROM Bookings WHERE status = 'Approved' AND DATE_FORMAT(created_at, '%Y-%m') = '$current_month'";
$month_revenue_res = mysqli_query($conn, $month_revenue_sql);
$month_revenue = ($month_revenue_res) ? mysqli_fetch_assoc($month_revenue_res)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKHall - Admin Dashboard</title>
    <link rel="stylesheet" href="style/admin-general.css">
    <link rel="stylesheet" href="style/admin.css">
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="top-navbar">
        <div class="logo">
            <a href="admin.php">
                <img src="../Image (Global)/SKHall Logo Cropped.png" alt="SKHall Logo">
            </a>
        </div>
        <span class="admin-welcome">Welcome back, Admin <?php echo htmlspecialchars($admin_name); ?></span>
        
        <div class="nav-links">
        
            <div class="nav-right">
                <a href="adminprofile.php" class="nav-btn login-btn">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/7c/Profile_avatar_placeholder_large.png" style="height: 30px; width: 30px; border-radius: 50%; object-fit: cover;"> 
                    Profile
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Layout -->
    <div class="admin-container">
        
        <!-- Left Sidebar Navigation -->
        <aside class="sidebar">
            <a href="admin.php" class="sidebar-btn active">
                <!-- Home Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M240-200h120v-240h240v240h120v-360L480-740 240-560v360Zm-80 80v-480l320-240 320 240v480H520v-240h-80v240H160Zm320-350Z"/></svg>
                Dashboard
            </a>
            <a href="admin-customer-man.php" class="sidebar-btn">
                <!-- Customer Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg>
                Customer Management
            </a>
            <a href="admin-booking-man.php" class="sidebar-btn">
                <!-- Booking/Calendar Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Zm280 240q-17 0-28.5-11.5T440-440q0-17 11.5-28.5T480-480q17 0 28.5 11.5T520-440q0 17-11.5 28.5T480-400Zm-160 0q-17 0-28.5-11.5T280-440q0-17 11.5-28.5T320-480q17 0 28.5 11.5T360-440q0 17-11.5 28.5T320-400Zm320 0q-17 0-28.5-11.5T600-440q0-17 11.5-28.5T640-480q17 0 28.5 11.5T680-440q0 17-11.5 28.5T640-400ZM480-240q-17 0-28.5-11.5T440-280q0-17 11.5-28.5T480-320q17 0 28.5 11.5T520-280q0 17-11.5 28.5T480-240Zm-160 0q-17 0-28.5-11.5T280-280q0-17 11.5-28.5T320-320q17 0 28.5 11.5T360-280q0 17-11.5 28.5T320-240Zm320 0q-17 0-28.5-11.5T600-280q0-17 11.5-28.5T640-320q17 0 28.5 11.5T680-280q0 17-11.5 28.5T640-240Z"/></svg>
                Booking Management
            </a>
            <a href="admin-hall-man.php" class="sidebar-btn">
                <!-- Hall/Building Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M320-480v-80h80v80h-80Zm240 0v-80h80v80h-80ZM120-80v-320h40v-160q0-66 25-124.5t68.5-102Q297-830 355.5-855T480-880q66 0 124.5 25t102 68.5Q750-743 775-684.5T800-560v160h40v320H120Zm80-80h80v-160h-80v160Zm160 0h80v-160h-80v160ZM240-400h200v-397q-86 14-143 80.5T240-560v160Zm280 0h200v-160q0-90-57-156.5T520-797v397Zm0 240h80v-160h-80v160Zm160 0h80v-160h-80v160Z"/></svg>
                Hall Management
            </a>
        </aside>

        <main class="main-content">
            <h2 class="title">Dashboard</h2>
            <div class="dashboard-stats">
                <div class="stat-box">
                    <div class="stat-header">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Zm280 240q-17 0-28.5-11.5T440-440q0-17 11.5-28.5T480-480q17 0 28.5 11.5T520-440q0 17-11.5 28.5T480-400Zm-160 0q-17 0-28.5-11.5T280-440q0-17 11.5-28.5T320-480q17 0 28.5 11.5T360-440q0 17-11.5 28.5T320-400Zm320 0q-17 0-28.5-11.5T600-440q0-17 11.5-28.5T640-480q17 0 28.5 11.5T680-440q0 17-11.5 28.5T640-400ZM480-240q-17 0-28.5-11.5T440-280q0-17 11.5-28.5T480-320q17 0 28.5 11.5T520-280q0 17-11.5 28.5T480-240Zm-160 0q-17 0-28.5-11.5T280-280q0-17 11.5-28.5T320-320q17 0 28.5 11.5T360-280q0 17-11.5 28.5T320-240Zm320 0q-17 0-28.5-11.5T600-280q0-17 11.5-28.5T640-320q17 0 28.5 11.5T680-280q0 17-11.5 28.5T640-240Z"/></svg>
                        Pending Booking
                    </div>
                    <div class="stat-value"><?php echo $pending_count; ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-header">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M320-480v-80h80v80h-80Zm240 0v-80h80v80h-80ZM120-80v-320h40v-160q0-66 25-124.5t68.5-102Q297-830 355.5-855T480-880q66 0 124.5 25t102 68.5Q750-743 775-684.5T800-560v160h40v320H120Zm80-80h80v-160h-80v160Zm160 0h80v-160h-80v160ZM240-400h200v-397q-86 14-143 80.5T240-560v160Zm280 0h200v-160q0-90-57-156.5T520-797v397Zm0 240h80v-160h-80v160Zm160 0h80v-160h-80v160Z"/></svg>
                        Total Hall
                    </div>
                    <div class="stat-value"><?php echo $hall_count; ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-header">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg>
                        Total User
                    </div>
                    <div class="stat-value"><?php echo $user_count; ?></div>
                </div>
            </div>

            <!-- Dashboard Widgets -->
            <div class="dashboard-widgets">
                <!-- Recent Bookings Widget -->
                <div class="widget-box">
                    <h3>Recent Bookings</h3>
                    <table class="widget-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Hall</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($recent_res) > 0) {
                                while ($row = mysqli_fetch_assoc($recent_res)) {
                                    $statusClass = 'status-' . strtolower($row['status']);
                                    echo "<tr>";
                                    echo "<td>#" . $row['booking_id'] . "</td>";
                                    echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['hall_name']) . "</td>";
                                    echo "<td><span class='widget-status $statusClass'>" . $row['status'] . "</span></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No recent bookings.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <a href="admin-booking-man.php" class="view-all-link">View All Bookings</a>
                </div>

                <!-- Top Halls Widget -->
                <div class="widget-box">
                    <h3>Top Performing Halls</h3>
                    <ul class="widget-list">
                        <?php
                        if (mysqli_num_rows($top_hall_res) > 0) {
                            while ($row = mysqli_fetch_assoc($top_hall_res)) {
                                echo "<li>";
                                echo "<span>" . htmlspecialchars($row['hall_name']) . "</span>";
                                echo "<span class='count'>" . $row['count'] . " Bookings</span>";
                                echo "</li>";
                            }
                        } else {
                            echo "<li>No data available.</li>";
                        }
                        ?>
                    </ul>
                </div>

                <!-- Revenue Widget -->
                <div class="widget-box">
                    <h3>Revenue Overview</h3>
                    <div class="revenue-stats">
                        <div class="revenue-item">
                            <span class="revenue-label">Total Revenue</span>
                            <span class="revenue-amount">RM <?php echo number_format((float)$total_revenue, 2); ?></span>
                        </div>
                        <div class="revenue-item">
                            <span class="revenue-label">This Month</span>
                            <span class="revenue-amount">RM <?php echo number_format((float)$month_revenue, 2); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Widget -->
                <div class="widget-box">
                    <h3>Quick Actions</h3>
                    <div class="quick-actions-grid">
                        <a href="admin-hall-man.php" class="action-card">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"><path d="M440-440H200v-80h240v-240h80v240h240v80H520v240h-80v-240Z"/></svg>
                            <span>Add Hall</span>
                        </a>
                        <a href="admin-customer-man.php" class="action-card">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"><path d="M720-400v-120H600v-80h120v-120h80v120h120v80H800v120h-80Zm-360-80q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM40-160v-112q0-34 17.5-62.5T104-378q62-31 126-46.5T360-440q66 0 130 15.5T616-378q29 15 46.5 43.5T680-272v112H40Z"/></svg>
                            <span>Add Customer</span>
                        </a>
                        <a href="admin-booking-man.php?status_filter=Pending" class="action-card">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"><path d="M320-280q17 0 28.5-11.5T360-320q0-17-11.5-28.5T320-360q-17 0-28.5 11.5T280-320q0 17 11.5 28.5T320-280Zm0-160q17 0 28.5-11.5T360-480q0-17-11.5-28.5T320-520q-17 0-28.5 11.5T280-480q0 17 11.5 28.5T320-440Zm0-160q17 0 28.5-11.5T360-640q0-17-11.5-28.5T320-680q-17 0-28.5 11.5T280-640q0 17 11.5 28.5T320-600Zm160 320h280v-80H480v80Zm0-160h280v-80H480v80Zm0-160h280v-80H480v80ZM200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H200Zm0-80h560v-560H200v560Zm0-560v560-560Z"/></svg>
                            <span>Pending</span>
                        </a>
                        <a href="adminprofile.php" class="action-card">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960"><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg>
                            <span>Profile</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>

    </div>
</body>
</html>