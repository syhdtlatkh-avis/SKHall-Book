<?php
// Main Controller for Booking Management Page.
// Connects to session and database configurations to manage booking records.
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

// Check Admin Login
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../Client/login.php");
    exit();
}

$admin_name_raw = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : "Admin";
$admin_name = ucfirst(preg_replace('/\.admin$/', '', $admin_name_raw));

// --- Handle Approve Booking ---
// Updates the booking status to 'Approved' in the database based on the booking ID.
if(isset($_POST['approve_booking_btn'])) {
    $booking_id = $_POST['booking_id'];
    $sql = "UPDATE bookings SET status='Approved' WHERE booking_id='$booking_id'";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking Approved Successfully'); window.location.href='admin-booking-man.php';</script>";
    } else {
        echo "<script>alert('Error Approving Booking: ".mysqli_error($conn)."');</script>";
    }
}

// --- Handle Reject Booking ---
// Updates the booking status to 'Rejected' and saves the rejection reason provided by the admin.
if(isset($_POST['reject_booking_btn'])) {
    $booking_id = $_POST['booking_id'];
    $reason = mysqli_real_escape_string($conn, $_POST['rejection_reason']);
    $sql = "UPDATE bookings SET status='Rejected', decline_reason='$reason' WHERE booking_id='$booking_id'";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking Rejected Successfully'); window.location.href='admin-booking-man.php';</script>";
    } else {
        echo "<script>alert('Error Rejecting Booking: ".mysqli_error($conn)."');</script>";
    }
}

// --- Handle Set to Pending ---
// Reverts a booking's status to 'Pending' and clears any existing rejection reason.
if(isset($_POST['pending_booking_btn'])) {
    $booking_id = $_POST['booking_id'];
    $sql = "UPDATE bookings SET status='Pending', decline_reason=NULL WHERE booking_id='$booking_id'";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Booking Status Reverted to Pending'); window.location.href='admin-booking-man.php';</script>";
    } else {
        echo "<script>alert('Error Updating Booking: ".mysqli_error($conn)."');</script>";
    }
}

// --- Sorting and Filtering Logic ---
// Retrieves sort parameters from the URL and validates them against a whitelist to prevent SQL injection.
$sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'booking_id';
$sort_order = isset($_GET['order']) ? $_GET['order'] : 'ASC';
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';

// Whitelist for sortable columns to prevent SQL injection
$allowed_sort_columns = ['booking_id', 'username', 'hall_name', 'start_date', 'end_date', 'total_price', 'status', 'created_at'];
if (!in_array($sort_column, $allowed_sort_columns)) {
    $sort_column = 'booking_id';
}
$sort_order = strtoupper($sort_order) === 'DESC' ? 'DESC' : 'ASC';

// For sort icons in table headers
$sort_icons = [
    'ASC' => '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="16px" fill="currentColor"><path d="M480-528 296-344l-56-56 240-240 240 240-56 56-184-184Z"/></svg>',
    'DESC' => '<svg xmlns="http://www.w3.org/2000/svg" height="16px" viewBox="0 -960 960 960" width="16px" fill="currentColor"><path d="M480-344 240-584l56-56 184 184 184-184 56 56-240 240Z"/></svg>'
];
$current_sort_icon = $sort_icons[$sort_order];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKHall - Booking Management</title>
    <link rel="stylesheet" href="style/admin-general.css">
    <link rel="stylesheet" href="style/admin-booking-man.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
            <a href="admin.php" class="sidebar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M240-200h120v-240h240v240h120v-360L480-740 240-560v360Zm-80 80v-480l320-240 320 240v480H520v-240h-80v240H160Zm320-350Z"/></svg>
                Dashboard
            </a>

            <a href="admin-customer-man.php" class="sidebar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg>
                Customer Management
            </a>

            <a href="admin-booking-man.php" class="sidebar-btn active">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Zm280 240q-17 0-28.5-11.5T440-440q0-17 11.5-28.5T480-480q17 0 28.5 11.5T520-440q0 17-11.5 28.5T480-400Zm-160 0q-17 0-28.5-11.5T280-440q0-17 11.5-28.5T320-480q17 0 28.5 11.5T360-440q0 17-11.5 28.5T320-400Zm320 0q-17 0-28.5-11.5T600-440q0-17 11.5-28.5T640-480q17 0 28.5 11.5T680-440q0 17-11.5 28.5T640-400ZM480-240q-17 0-28.5-11.5T440-280q0-17 11.5-28.5T480-320q17 0 28.5 11.5T520-280q0 17-11.5 28.5T480-240Zm-160 0q-17 0-28.5-11.5T280-280q0-17 11.5-28.5T320-320q17 0 28.5 11.5T360-280q0 17-11.5 28.5T320-240Zm320 0q-17 0-28.5-11.5T600-280q0-17 11.5-28.5T640-320q17 0 28.5 11.5T680-280q0 17-11.5 28.5T640-240Z"/></svg>
                Booking Management
            </a>

            <a href="admin-hall-man.php" class="sidebar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M320-480v-80h80v80h-80Zm240 0v-80h80v80h-80ZM120-80v-320h40v-160q0-66 25-124.5t68.5-102Q297-830 355.5-855T480-880q66 0 124.5 25t102 68.5Q750-743 775-684.5T800-560v160h40v320H120Zm80-80h80v-160h-80v160Zm160 0h80v-160h-80v160ZM240-400h200v-397q-86 14-143 80.5T240-560v160Zm280 0h200v-160q0-90-57-156.5T520-797v397Zm0 240h80v-160h-80v160Zm160 0h80v-160h-80v160Z"/></svg>
                Hall Management
            </a>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="title-container">
                <h2 class="title">Booking Management</h2>
            </div>

            <div class="controls-container">
                <div class="sort-wrapper">
                    <button class="nav-btn search-btn sort-toggle-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M440-160q-17 0-28.5-11.5T400-200v-240L168-736q-15-20-4.5-42t36.5-22h560q26 0 36.5 22t-4.5 42L560-440v240q0 17-11.5 28.5T520-160h-80Zm40-308 198-252H282l198 252Zm0 0Z"/></svg>
                        Sort
                    </button>
                    
                    <div class="sort-bubble" id="sortBubble">
                        <form method="GET" action="admin-booking-man.php">
                            <div class="sort-section">
                                <label>Sort by Attribute</label>
                                <div class="attribute-buttons">
                                    <label class="radio-btn-wrapper"><input type="radio" name="sort" value="booking_id" <?php if ($sort_column == 'booking_id') echo 'checked'; ?>><span class="radio-btn-span">ID</span></label>
                                    <label class="radio-btn-wrapper"><input type="radio" name="sort" value="username" <?php if ($sort_column == 'username') echo 'checked'; ?>><span class="radio-btn-span">Customer</span></label>
                                    <label class="radio-btn-wrapper"><input type="radio" name="sort" value="hall_name" <?php if ($sort_column == 'hall_name') echo 'checked'; ?>><span class="radio-btn-span">Hall Name</span></label>
                                    <label class="radio-btn-wrapper"><input type="radio" name="sort" value="start_date" <?php if ($sort_column == 'start_date') echo 'checked'; ?>><span class="radio-btn-span">Start Date</span></label>
                                    <label class="radio-btn-wrapper"><input type="radio" name="sort" value="status" <?php if ($sort_column == 'status') echo 'checked'; ?>><span class="radio-btn-span">Status</span></label>
                                </div>
                            </div>
                            <div class="sort-section" style="margin-top: 15px;">
                                <label>Filter by Status</label>
                                <div class="attribute-buttons status-filter-buttons">
                                    <label class="radio-btn-wrapper"><input type="radio" name="status_filter" value="" <?php if (empty($status_filter)) echo 'checked'; ?>><span class="radio-btn-span status-filter-all">All</span></label>
                                    <label class="radio-btn-wrapper"><input type="radio" name="status_filter" value="Pending" <?php if ($status_filter == 'Pending') echo 'checked'; ?>><span class="radio-btn-span status-filter-pending">Pending</span></label>
                                    <label class="radio-btn-wrapper"><input type="radio" name="status_filter" value="Approved" <?php if ($status_filter == 'Approved') echo 'checked'; ?>><span class="radio-btn-span status-filter-approved">Approved</span></label>
                                    <label class="radio-btn-wrapper"><input type="radio" name="status_filter" value="Rejected" <?php if ($status_filter == 'Rejected') echo 'checked'; ?>><span class="radio-btn-span status-filter-rejected">Rejected</span></label>
                                </div>
                            </div>
                            
                            <div class="sort-section" style="margin-top: 15px; margin-bottom: 15px;">
                                <label>Sort Order</label>
                                <div class="sort-buttons">
                                    <label class="radio-btn-wrapper">
                                        <input type="radio" name="order" value="ASC" <?php if ($sort_order == 'ASC') echo 'checked'; ?>>
                                        <span class="sort-btn-span"><svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-528 296-344l-56-56 240-240 240 240-56 56-184-184Z"/></svg>ASC</span>
                                    </label>
                                    <label class="radio-btn-wrapper">
                                        <input type="radio" name="order" value="DESC" <?php if ($sort_order == 'DESC') echo 'checked'; ?>>
                                        <span class="sort-btn-span"><svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-344 240-584l56-56 184 184 184-184 56 56-240 240Z"/></svg>DESC</span>
                                    </label>
                                </div>
                            </div>

                            <div class="sort-actions">
                                <a href="admin-booking-man.php" class="action-btn reset-btn" style="text-align: center; text-decoration: none; line-height: 2;">Reset</a>
                                <button type="submit" class="action-btn apply-btn">Apply</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="search-wrapper">
                    <form method="GET" action="admin-booking-man.php" class="search-form" style="display: flex; flex: 1; gap: 5px;">
                        <div class="search-input-wrapper" style="position: relative; flex: 1; display: flex; align-items: center;">
                            <input type="text" name="search" class="search-bar" placeholder="Search bookings... (e.g. Booking ID, Username, Hall Name)" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding-right: 30px;">
                            <span class="clear-search-btn" style="position: absolute; right: 10px; cursor: pointer; display: none; align-items: center; justify-content: center;"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                        </div>
                        <button type="submit" class="nav-btn search-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/></svg>
                            Search
                        </button>
                    </form>
                </div>
            </div>

            <div class="table-container">
                <table class="booking-table">
                    <thead>
                        <tr>
                            <th data-column="booking_id">ID <span class="sort-icon-container"><?php if ($sort_column == 'booking_id') echo $current_sort_icon; ?></span></th>
                            <th data-column="username">Customer <span class="sort-icon-container"><?php if ($sort_column == 'username') echo $current_sort_icon; ?></span></th>
                            <th data-column="hall_name">Hall <span class="sort-icon-container"><?php if ($sort_column == 'hall_name') echo $current_sort_icon; ?></span></th>
                            <th data-column="start_date">Start Date <span class="sort-icon-container"><?php if ($sort_column == 'start_date') echo $current_sort_icon; ?></span></th>
                            <th data-column="end_date">End Date <span class="sort-icon-container"><?php if ($sort_column == 'end_date') echo $current_sort_icon; ?></span></th>
                            <th data-column="total_price">Total Price <span class="sort-icon-container"><?php if ($sort_column == 'total_price') echo $current_sort_icon; ?></span></th>
                            <th data-column="status">Status <span class="sort-icon-container"><?php if ($sort_column == 'status') echo $current_sort_icon; ?></span></th>
                            <th data-column="created_at">Booked On <span class="sort-icon-container"><?php if ($sort_column == 'created_at') echo $current_sort_icon; ?></span></th>
                            <th data-column="action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // --- Build SQL Query ---
                        // Fetches booking data joined with user and hall information, applying filters and sorting.
                        $sql = "SELECT b.booking_id, u.username, h.hall_name, v.company_name, b.start_date, b.end_date, b.total_price, b.status, b.created_at, b.decline_reason 
                                FROM Bookings b
                                JOIN Users u ON b.user_id = u.user_id
                                JOIN Halls h ON b.hall_id = h.hall_id
                                JOIN Vendors v ON h.vendor_id = v.vendor_id";
                        
                        $whereClauses = [];

                        // Apply status filter
                        if (!empty($status_filter)) {
                            $whereClauses[] = "b.status = '" . mysqli_real_escape_string($conn, $status_filter) . "'";
                        }

                        // Apply search filter
                        if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
                            $s = mysqli_real_escape_string($conn, trim($_GET['search']));
                            $whereClauses[] = "(b.booking_id LIKE '%$s%' OR u.username LIKE '%$s%' OR h.hall_name LIKE '%$s%')";
                        }

                        if (!empty($whereClauses)) {
                            $sql .= " WHERE " . implode(" AND ", $whereClauses);
                        }

                        // Apply sorting
                        $sql .= " ORDER BY $sort_column $sort_order";

                        $result = mysqli_query($conn, $sql);
                        if(mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['booking_id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['hall_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['start_date']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['end_date']) . "</td>";
                                echo "<td>RM " . htmlspecialchars(number_format($row['total_price'], 2)) . "</td>";
                                $status_class = 'status-' . strtolower(htmlspecialchars($row['status']));
                                echo "<td><span class='status-badge " . $status_class . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                                echo "<td>" . htmlspecialchars(date('Y-m-d H:i', strtotime($row['created_at']))) . "</td>";
                                echo "<td class='action-cell'>";
                                if ($row['status'] == 'Pending') {
                                    echo "<button class='approve-btn' data-booking-id='" . $row['booking_id'] . "'>Approve</button>";
                                    echo "<button class='reject-btn' data-booking-id='" . $row['booking_id'] . "'>Reject</button>";
                                } else {
                                    echo "<button class='pending-btn' data-booking-id='" . $row['booking_id'] . "'>Pending</button>";
                                    if ($row['status'] == 'Rejected') {
                                        echo "<button class='reason-btn' data-booking-id='" . $row['booking_id'] . "' data-reason='" . htmlspecialchars($row['decline_reason'] ?? '', ENT_QUOTES) . "'>Reason</button>";
                                    } elseif ($row['status'] == 'Approved') {
                                        echo "<button class='receipt-btn' 
                                                data-booking-id='" . $row['booking_id'] . "'
                                                data-username='" . htmlspecialchars($row['username'], ENT_QUOTES) . "'
                                                data-hall-name='" . htmlspecialchars($row['hall_name'], ENT_QUOTES) . "'
                                                data-vendor-name='" . htmlspecialchars($row['company_name'], ENT_QUOTES) . "'
                                                data-amount='" . htmlspecialchars($row['total_price']) . "'
                                                data-start-date='" . htmlspecialchars($row['start_date']) . "'
                                                data-end-date='" . htmlspecialchars($row['end_date']) . "'
                                              >Receipt</button>";
                                    }
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9'>No bookings found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <div class="overlay" id="rejectBookingOverlay">
        <div class="overlay-container">
            <div class="overlay-header">
                <h2>Reject Booking</h2>
                <span class="close-btn" id="closeRejectPopupBtn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
            </div>
            <div class="overlay-body">
                <form id="rejectBookingForm" method="POST" action="admin-booking-man.php" novalidate>
                    <input type="hidden" id="reject-booking-id" name="booking_id">
                    <input type="hidden" name="reject_booking_btn" value="true">
                    <div class="input-group">
                        <label for="rejection-reason">Reason for Rejection</label>
                        <textarea id="rejection-reason" name="rejection_reason" rows="5" required placeholder="Insert reason..."></textarea>
                    </div>
                    <div class="popup-actions">
                        <button type="button" class="action-btn reset-btn" id="cancelRejectBtn">Cancel</button>
                        <button type="submit" class="action-btn apply-btn">Submit Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="overlay" id="receiptOverlay">
        <div class="overlay-container" style="max-width: 500px; height: auto; max-height: 90vh;">
            <div class="overlay-header">
                <h2>Booking Receipt</h2>
                <span class="close-btn" id="closeReceiptPopupBtn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
            </div>
            <div class="overlay-body" style="display: block; padding: 20px;">
                <div class="receipt-preview">
                    <div class="receipt-row"><span class="receipt-label">Booking ID</span><span class="receipt-value" id="rec-id"></span></div>
                    <div class="receipt-row"><span class="receipt-label">Customer</span><span class="receipt-value" id="rec-user"></span></div>
                    <div class="receipt-row"><span class="receipt-label">Hall</span><span class="receipt-value" id="rec-hall"></span></div>
                    <div class="receipt-row"><span class="receipt-label">Vendor</span><span class="receipt-value" id="rec-vendor"></span></div>
                    <div class="receipt-row"><span class="receipt-label">Date Range</span><span class="receipt-value" id="rec-date"></span></div>
                    <div class="receipt-row" style="margin-top: 15px; border-top: 2px solid #333; padding-top: 10px; border-bottom: none;"><span class="receipt-label" style="color: #0d563f; font-size: 1.1rem;">AMOUNT PAID</span><span class="receipt-value" id="rec-amount" style="color: #0d563f; font-size: 1.1rem;"></span></div>
                </div>
                <div class="popup-actions">
                    <button type="button" id="generatePdfBtn" class="action-btn apply-btn" style="text-align: center; text-decoration: none; line-height: 1.5;">Generate Receipt PDF</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- Bubble Management ---
        const sortBubble = document.getElementById('sortBubble');
        const sortToggleBtn = document.querySelector('.sort-toggle-btn');

        sortToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sortBubble.classList.toggle('show');
        });

        window.addEventListener('click', function(e) {
            if (sortBubble.classList.contains('show') && !sortBubble.contains(e.target) && !sortToggleBtn.contains(e.target)) {
                sortBubble.classList.remove('show');
            }
        });

        // --- Search Bar Clear Button Logic ---
        const searchInput = document.querySelector('.search-bar');
        const clearBtn = document.querySelector('.clear-search-btn');

        if (searchInput && clearBtn) {
            if (searchInput.value.trim() !== '') clearBtn.style.display = 'flex';
            searchInput.addEventListener('input', () => {
                clearBtn.style.display = searchInput.value.trim() !== '' ? 'flex' : 'none';
            });
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.closest('form').submit();
            });
        }

        // --- Approve & Reject Logic ---
        const tableBodyEl = document.querySelector('.booking-table tbody');
        const rejectOverlay = document.getElementById('rejectBookingOverlay');
        const closeRejectBtn = document.getElementById('closeRejectPopupBtn');
        const cancelRejectBtn = document.getElementById('cancelRejectBtn');
        const rejectForm = document.getElementById('rejectBookingForm');
        const receiptOverlay = document.getElementById('receiptOverlay');
        const closeReceiptBtn = document.getElementById('closeReceiptPopupBtn');
        const generatePdfBtn = document.getElementById('generatePdfBtn');

        function generateReceipt() {
            const id = document.getElementById('rec-id').textContent;
            const user = document.getElementById('rec-user').textContent;
            const hall = document.getElementById('rec-hall').textContent;
            const vendor = document.getElementById('rec-vendor').textContent;
            const date = document.getElementById('rec-date').textContent;
            const amount = document.getElementById('rec-amount').textContent;

            // Create a temporary container for the PDF content
            const content = document.createElement('div');
            content.style.padding = '40px';
            content.style.fontFamily = '"Tenor Sans", sans-serif';
            content.style.color = '#333';
            content.style.background = '#fff';
            
            content.innerHTML = `
                <div style="text-align: center; margin-bottom: 40px; border-bottom: 2px solid #0d563f; padding-bottom: 20px;">
                    <h1 style="color: #0d563f; margin: 0; font-size: 2.5rem;">SKHall</h1>
                    <p style="margin: 5px 0; font-size: 1.1rem; color: #555;">Official Booking Receipt</p>
                </div>
                
                <div style="margin-bottom: 30px;">
                    <p style="font-size: 0.9rem; color: #777; margin: 0;">Date Issued: ${new Date().toLocaleDateString()}</p>
                    <p style="font-size: 0.9rem; color: #777; margin: 5px 0 0 0;">Booking Reference: <strong>${id}</strong></p>
                </div>

                <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                    <tr style="background-color: #f9f9f9;">
                        <td style="padding: 12px; border-bottom: 1px solid #eee; font-weight: bold;">Customer Name</td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: right;">${user}</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee; font-weight: bold;">Hall Name</td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: right;">${hall}</td>
                    </tr>
                    <tr style="background-color: #f9f9f9;">
                        <td style="padding: 12px; border-bottom: 1px solid #eee; font-weight: bold;">Vendor</td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: right;">${vendor}</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid #eee; font-weight: bold;">Booking Period</td>
                        <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: right;">${date}</td>
                    </tr>
                </table>

                <div style="text-align: right; margin-top: 20px;">
                    <p style="font-size: 1.2rem; font-weight: bold; color: #0d563f; margin: 0;">TOTAL PAID</p>
                    <p style="font-size: 2rem; font-weight: bold; color: #000; margin: 10px 0;">${amount}</p>
                </div>

                <div style="margin-top: 60px; text-align: center; font-size: 0.8rem; color: #999; border-top: 1px solid #eee; padding-top: 20px;">
                    <p>Thank you for choosing SKHall for your memorable moments.</p>
                    <p>This is a computer-generated receipt and requires no signature.</p>
                </div>
            `;

            const opt = {
                margin:       10,
                filename:     `Receipt_${id.replace('#', '')}.pdf`,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(content).toPdf().get('pdf').then(function (pdf) {
                window.open(pdf.output('bloburl'), '_blank');
            });
        }

        function showRejectPopup() {
            rejectOverlay.style.display = 'flex';
            void rejectOverlay.offsetWidth;
            rejectOverlay.classList.add('show');
        }

        function hideRejectPopup() {
            rejectOverlay.classList.remove('show');
            setTimeout(() => {
                rejectOverlay.style.display = 'none';
                rejectForm.reset();
            }, 300);
        }

        function showReceiptPopup() {
            receiptOverlay.style.display = 'flex';
            void receiptOverlay.offsetWidth;
            receiptOverlay.classList.add('show');
        }

        function hideReceiptPopup() {
            receiptOverlay.classList.remove('show');
            setTimeout(() => { receiptOverlay.style.display = 'none'; }, 300);
        }

        closeRejectBtn.addEventListener('click', hideRejectPopup);
        cancelRejectBtn.addEventListener('click', hideRejectPopup);
        rejectOverlay.addEventListener('click', (e) => {
            if (e.target === rejectOverlay) hideRejectPopup();
        });
        closeReceiptBtn.addEventListener('click', hideReceiptPopup);
        receiptOverlay.addEventListener('click', (e) => {
            if (e.target === receiptOverlay) hideReceiptPopup();
        });
        generatePdfBtn.addEventListener('click', generateReceipt);

        tableBodyEl.addEventListener('click', function(e) {
            const target = e.target;
            if (target.classList.contains('approve-btn')) {
                const bookingId = target.dataset.bookingId;
                if (confirm(`Are you sure you want to APPROVE booking #${bookingId}?`)) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'admin-booking-man.php';
                    
                    const inputId = document.createElement('input');
                    inputId.type = 'hidden';
                    inputId.name = 'booking_id';
                    inputId.value = bookingId;
                    
                    const inputBtn = document.createElement('input');
                    inputBtn.type = 'hidden';
                    inputBtn.name = 'approve_booking_btn';
                    inputBtn.value = 'true';
                    
                    form.appendChild(inputId);
                    form.appendChild(inputBtn);
                    document.body.appendChild(form);
                    form.submit();
                }
            } else if (target.classList.contains('reject-btn')) {
                const bookingId = target.dataset.bookingId;
                document.getElementById('reject-booking-id').value = bookingId;
                showRejectPopup();
            } else if (target.classList.contains('pending-btn')) {
                const bookingId = target.dataset.bookingId;
                if (confirm(`Are you sure you want to revert booking #${bookingId} to PENDING?`)) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = 'admin-booking-man.php';
                    
                    const inputId = document.createElement('input');
                    inputId.type = 'hidden';
                    inputId.name = 'booking_id';
                    inputId.value = bookingId;
                    
                    const inputBtn = document.createElement('input');
                    inputBtn.type = 'hidden';
                    inputBtn.name = 'pending_booking_btn';
                    inputBtn.value = 'true';
                    
                    form.appendChild(inputId);
                    form.appendChild(inputBtn);
                    document.body.appendChild(form);
                    form.submit();
                }
            } else if (target.classList.contains('reason-btn')) {
                const bookingId = target.dataset.bookingId;
                const reason = target.dataset.reason;
                document.getElementById('reject-booking-id').value = bookingId;
                document.getElementById('rejection-reason').value = reason;
                showRejectPopup();
            } else if (target.classList.contains('receipt-btn')) {
                const bId = target.dataset.bookingId;
                const user = target.dataset.username;
                const hall = target.dataset.hallName;
                const vendor = target.dataset.vendorName;
                const amount = target.dataset.amount;
                const start = target.dataset.startDate;
                const end = target.dataset.endDate;

                document.getElementById('rec-id').textContent = '#' + bId;
                document.getElementById('rec-user').textContent = user;
                document.getElementById('rec-hall').textContent = hall;
                document.getElementById('rec-vendor').textContent = vendor;
                document.getElementById('rec-date').textContent = start + ' to ' + end;
                document.getElementById('rec-amount').textContent = 'RM ' + parseFloat(amount).toFixed(2);

                showReceiptPopup();
            }
        });

        rejectForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!this.checkValidity()) {
                this.querySelector(':invalid')?.reportValidity();
                return;
            }
            const bookingId = document.getElementById('reject-booking-id').value;
            const reason = document.getElementById('rejection-reason').value;

            if (confirm(`Are you sure you want to REJECT booking #${bookingId}?`)) {
                this.submit();
            }
        });
    </script>
</body>
</html>