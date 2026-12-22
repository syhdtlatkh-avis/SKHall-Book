<?php
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

$clash_error = false;
if (isset($_GET['clash_error']) && $_GET['clash_error'] == 'true') {
    $clash_error = true;
}

$booking_success = false;
if (isset($_GET['booking_success']) && $_GET['booking_success'] == 'true') {
    $booking_success = true;
}
?>
<!DOCTYPE html>

<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SKHall - Browse Halls</title>

    <link rel="stylesheet" href="Style/general.css">
    <link rel="stylesheet" href="Style/browse.css">
</head>

<body>

    <nav class="top-navbar">

        <div class="hamburger">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <div class="logo">
            <a href="index.php">
                <img src="../Image (Global)/SKHall Logo Cropped.png" alt="SKHall Logo">
            </a>
        </div>
        
        <div class="nav-links">
            
            <div class="nav-center">
                <form action="browse.php" method="GET">
                    <input type="text" name="search" class="search-bar" placeholder="Search Halls... (e.g. Hall Name, Hall Vendor, Hall Owner, Hall Address)" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit" class="nav-btn search-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/></svg>Search</button>
                </form>
            </div>

            <div class="nav-right">

                <div class="dropdown">

                    <button class="nav-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M320-480v-80h80v80h-80Zm240 0v-80h80v80h-80ZM120-80v-320h40v-160q0-66 25-124.5t68.5-102Q297-830 355.5-855T480-880q66 0 124.5 25t102 68.5Q750-743 775-684.5T800-560v160h40v320H120Zm80-80h80v-160h-80v160Zm160 0h80v-160h-80v160ZM240-400h200v-397q-86 14-143 80.5T240-560v160Zm280 0h200v-160q0-90-57-156.5T520-797v397Zm0 240h80v-160h-80v160Zm160 0h80v-160h-80v160Z"/></svg>
                    Halls<svg class="dropdown-arrow" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-360 280-560h400L480-360Z"/></svg>
                    </button>

                    <div class="dropdown-content">
                        <a href="browse.php">Browse All</a>
                        <?php
                        $nav_vendor_sql = "SELECT company_name FROM Vendors ORDER BY company_name ASC";
                        $nav_vendor_res = mysqli_query($conn, $nav_vendor_sql);
                        if ($nav_vendor_res) {
                            while($nav_row = mysqli_fetch_assoc($nav_vendor_res)) {
                                echo '<a href="browse.php?search='.urlencode($nav_row['company_name']).'">'.htmlspecialchars($nav_row['company_name']).'</a>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="dropdown">

                    <button class="nav-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M478-240q21 0 35.5-14.5T528-290q0-21-14.5-35.5T478-340q-21 0-35.5 14.5T428-290q0 21 14.5 35.5T478-240Zm-36-154h74q0-33 7.5-52t42.5-52q26-26 41-49.5t15-56.5q0-56-41-86t-97-30q-57 0-92.5 30T342-618l66 26q5-18 22.5-39t53.5-21q32 0 48 17.5t16 38.5q0 20-12 37.5T506-526q-44 39-54 59t-10 73Zm38 314q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z"/></svg>
                    Help<svg class="dropdown-arrow" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-360 280-560h400L480-360Z"/></svg>
                    </button>

                    <div class="dropdown-content">
                        <a href="faq.php">FAQ</a>
                        <a href="contactus.php">Contact Us</a>
                    </div>
                </div>

                <a href="aboutus.php" class="nav-btn" style="display: flex; align-items: center; gap: 5px; text-decoration: none;"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-400q33 0 56.5-23.5T560-480q0-33-23.5-56.5T480-560q-33 0-56.5 23.5T400-480q0 33 23.5 56.5T480-400ZM320-240h320v-23q0-24-13-44t-36-30q-26-11-53.5-17t-57.5-6q-30 0-57.5 6T369-337q-23 10-36 30t-13 44v23ZM720-80H240q-33 0-56.5-23.5T160-160v-640q0-33 23.5-56.5T240-880h320l240 240v480q0 33-23.5 56.5T720-80Zm0-80v-446L526-800H240v640h480Zm-480 0v-640 640Z"/></svg>
                About Us</a>
            </div>
            
            <?php
            if(isset($_SESSION['user_id'])) {
                // User is logged in
                $displayName = ucfirst($_SESSION['user_name']);
                $sessImg = $_SESSION['user_image'];
                $displayImg = "https://upload.wikimedia.org/wikipedia/commons/7/7c/Profile_avatar_placeholder_large.png";
                if (!empty($sessImg)) {
                    $displayImg = (strpos($sessImg, 'http') === 0 || strpos($sessImg, '../') === 0)
                        ? $sessImg
                        : "../" . $sessImg;
                }
                echo '<a href="profile.php" class="nav-btn login-btn"><img src="'.htmlspecialchars($displayImg).'" style="height: 30px; width: 30px; border-radius: 50%; object-fit: cover;"> '.$displayName.'</a>';
            } 
            elseif(isset($_SESSION['admin_id'])) {
                // Admin is logged in
                echo '<a href="../Admin/admin.php" class="nav-btn login-btn"><img src="https://upload.wikimedia.org/wikipedia/commons/7/7c/Profile_avatar_placeholder_large.png" style="height: 30px; width: 30px; border-radius: 50%; object-fit: cover;"> Dashboard</a>';
            }
            else {
                // Not logged in
                echo '<a href="login.php" class="nav-btn login-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-120v-80h280v-560H480v-80h280q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H480Zm-80-160-55-58 102-102H120v-80h327L345-622l55-58 200 200-200 200Z"/></svg> Login / Sign Up</a>';
            }
            ?>
            <script src="Script/hamburger.js"></script>
        </div>
    </nav>

    <div class="browse-container">
        
        <?php
        $sql = "SELECT v.vendor_id, v.company_name, v.owner_name, v.phone_number, 
                       h.hall_id, h.hall_name, h.description, h.address, h.latitude, h.longitude, h.price_per_day 
                FROM Vendors v 
                JOIN Halls h ON v.vendor_id = h.vendor_id";
        
        if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
            $search = mysqli_real_escape_string($conn, trim($_GET['search']));
            $sql .= " WHERE v.company_name LIKE '%$search%' OR h.hall_name LIKE '%$search%' OR h.address LIKE '%$search%' OR v.owner_name LIKE '%$search%' OR h.description LIKE '%$search%'";
        }

        $sql .= " ORDER BY v.vendor_id, h.hall_name";
        $result = mysqli_query($conn, $sql);

        $current_vendor_id = null;
        $is_first = true;

        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                // Check if vendor changed
                if ($current_vendor_id !== $row['vendor_id']) {
                    if (!$is_first) {
                        echo '</div></div>'; // Close previous halls-grid and vendor-container
                    }
                    $current_vendor_id = $row['vendor_id'];
                    $is_first = false;
                    
                    echo '<div class="vendor-container">';
                    echo '<h2 class="vendor-title">' . htmlspecialchars($row['company_name']) . '</h2>';
                    echo '<div class="halls-grid">';
                }

                // Fetch images
                $hall_id = $row['hall_id'];
                $sqlImg = "SELECT image_path FROM Hall_Images WHERE hall_id = '$hall_id'";
                $resImg = mysqli_query($conn, $sqlImg);
                $images = [];
                while($imgRow = mysqli_fetch_assoc($resImg)) {
                    $images[] = $imgRow['image_path'];
                }
                
                $mainImage = "../Image (Global)/placeholder.png";
                if (!empty($images)) {
                    if (strpos($images[0], 'http') === 0 || strpos($images[0], '../') === 0) {
                        $mainImage = $images[0];
                    } else {
                        $mainImage = "../" . $images[0];
                    }
                }

                // Output Card
                ?>
                <div class="hall-card" data-target="overlay-<?php echo $hall_id; ?>">
                    
                    <img src="<?php echo htmlspecialchars($mainImage); ?>" alt="Hall Image" referrerpolicy="no-referrer" onerror="this.onerror=null; this.src='../Image (Global)/placeholder.png';">
                    <div class="hall-details">
                        <h3 class="hall-name"><?php echo htmlspecialchars($row['hall_name']); ?></h3>
                        <p class="hall-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                    </div>
                </div>

                <!-- Unique Overlay for this Hall -->
                <div id="overlay-<?php echo $hall_id; ?>" class="overlay"
                     data-hall-id="<?php echo $hall_id; ?>"
                     data-hall-name="<?php echo htmlspecialchars($row['hall_name']); ?>"
                     data-price="<?php echo $row['price_per_day']; ?>"
                     data-owner="<?php echo htmlspecialchars($row['owner_name']); ?>"
                     data-phone="<?php echo htmlspecialchars($row['phone_number']); ?>"
                     data-address="<?php echo htmlspecialchars($row['address']); ?>">
                    <div class="overlay-container">
                        
                        <div class="overlay-header">
                            <h2><?php echo htmlspecialchars($row['hall_name']); ?> - RM<?php echo $row['price_per_day']; ?> per day</h2>
                            <span class="close-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                        </div>

                        <div class="overlay-body">
                            <div class="left-panel">
                                <div class="overlay-carousel">
                                    <button class="carousel-btn prev-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/></svg></button>
                                    
                                    <div class="carousel-images">
                                        <?php 
                                        if (empty($images)) {
                                            echo '<img src="../Image (Global)/placeholder.png" class="carousel-img active">';
                                        } else {
                                            foreach($images as $index => $img) {
                                                $activeClass = ($index === 0) ? 'active' : '';
                                                $displayImg = (strpos($img, 'http') === 0 || strpos($img, '../') === 0) ? $img : "../" . $img;
                                                echo '<img src="'.htmlspecialchars($displayImg).'" class="carousel-img '.$activeClass.'" referrerpolicy="no-referrer">';
                                            }
                                        }
                                        ?>
                                    </div>

                                    <button class="carousel-btn next-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M400-240 640-480 400-720l-56 56 184 184-184 184 56 56Z"/></svg></button>
                                    
                                    <div class="carousel-indicators">
                                        <?php 
                                        if (empty($images)) {
                                            echo '<div class="indicator active" data-slide="0"></div>';
                                        } else {
                                            for($i = 0; $i < count($images); $i++) {
                                                $activeClass = ($i === 0) ? 'active' : '';
                                                echo '<div class="indicator '.$activeClass.'" data-slide="'.$i.'"></div>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="hall-info-content">
                                    <h3><?php echo htmlspecialchars($row['hall_name']); ?></h3>
                                    <p class="hall-desc-full" data-full-text="<?php echo htmlspecialchars($row['description']); ?>"></p>
                                    
                                    <p class="info-row">
                                        <strong>Owner:</strong> <span><?php echo htmlspecialchars($row['owner_name']); ?></span>
                                    </p>
                                    <p class="info-row">
                                        <strong>Phone:</strong> <span><?php echo htmlspecialchars($row['phone_number']); ?></span>
                                    </p>
                                    <p class="info-row">
                                        <strong>Address:</strong> <span class="overlay-address" data-full-text="<?php echo htmlspecialchars($row['address']); ?>"></span>
                                    </p>
                                </div>
                            </div>

                            <div class="right-panel">
                                <div class="map-container">
                                    <?php 
                                    $mapSrc = "";
                                    if ($row['latitude'] && $row['longitude']) {
                                        $mapSrc = "https://maps.google.com/maps?q={$row['latitude']},{$row['longitude']}&hl=en&z=14&output=embed";
                                    } else {
                                        $mapSrc = "https://maps.google.com/maps?q=" . urlencode($row['address']) . "&hl=en&z=14&output=embed";
                                    }
                                    ?>
                                    <iframe src="<?php echo $mapSrc; ?>" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                </div>

                                <div class="date-section">
                                    <label>Start Date</label>
                                    <input type="date" class="date-input start-date">

                                    <label>End Date</label>
                                    <input type="date" class="date-input end-date">

                                    <div class="single-day-option">
                                        <input type="checkbox" class="single-day-check">
                                        <label>Single Day</label>
                                    </div>
                                </div>

                                <button class="book-now-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Zm280 240q-17 0-28.5-11.5T440-440q0-17 11.5-28.5T480-480q17 0 28.5 11.5T520-440q0 17-11.5 28.5T480-400Zm-160 0q-17 0-28.5-11.5T280-440q0-17 11.5-28.5T320-480q17 0 28.5 11.5T360-440q0 17-11.5 28.5T320-400Zm320 0q-17 0-28.5-11.5T600-440q0-17 11.5-28.5T640-480q17 0 28.5 11.5T680-440q0 17-11.5 28.5T640-400ZM480-240q-17 0-28.5-11.5T440-280q0-17 11.5-28.5T480-320q17 0 28.5 11.5T520-280q0 17-11.5 28.5T480-240Zm-160 0q-17 0-28.5-11.5T280-280q0-17 11.5-28.5T320-320q17 0 28.5 11.5T360-280q0 17-11.5 28.5T320-240Zm320 0q-17 0-28.5-11.5T600-280q0-17 11.5-28.5T640-320q17 0 28.5 11.5T680-280q0 17-11.5 28.5T640-240Z"/></svg>
                                Book Now</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            echo '</div></div>'; // Close last container
        } else {
            echo '<p style="padding: 20px;">No halls found.</p>';
        }
        ?>

        <!-- Confirmation Overlay -->
        <div id="confirmation-overlay" class="overlay" style="z-index: 1100;">
            <div class="overlay-container" style="height: auto; max-width: 500px;">
                <div class="overlay-header">
                    <h2>Confirm Reservation</h2>
                    <span class="close-btn" id="confirm-close"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                </div>
                <div class="overlay-body" style="flex-direction: column; padding: 20px;">
                    <p><strong>Hall:</strong> <span id="conf-hall-name"></span></p>
                    <p><strong>Price per Day:</strong> RM <span id="conf-price"></span></p>
                    <p><strong>Dates:</strong> <span id="conf-dates"></span></p>
                    <p><strong>Total Price:</strong> RM <span id="conf-total"></span></p>
                    <p><strong>Address:</strong> <span id="conf-address"></span></p>
                    <p><strong>Owner:</strong> <span id="conf-owner"></span></p>
                    <p><strong>Phone:</strong> <span id="conf-phone"></span></p>
                    
                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="button" id="conf-cancel-btn" class="book-now-btn" style="background-color: grey; flex: 1;">Cancel</button>
                        <button type="button" id="conf-proceed-btn" class="book-now-btn" style="flex: 1;">Confirm</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Overlay -->
        <div id="payment-overlay" class="overlay" style="z-index: 1150;">
            <div class="overlay-container" style="height: auto; max-width: 500px;">
                <div class="overlay-header">
                    <h2>Make Payment</h2>
                    <span class="close-btn" id="payment-close"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                </div>
                <div class="overlay-body" style="flex-direction: column; padding: 20px;">
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">Total Amount: <strong>RM <span id="pay-amount"></span></strong></p>
                    <label style="font-weight: bold; margin-bottom: 10px;">Select Payment Method:</label>
                    <div class="payment-methods">
                        <div class="payment-option" data-method="TnG eWallet">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/fb/Touch_%27n_Go_eWallet_logo.svg/250px-Touch_%27n_Go_eWallet_logo.svg.png" alt="TnG">
                            <span>TnG eWallet</span>
                        </div>
                        <div class="payment-option" data-method="ShopeePay">
                            <img src="https://brandlogos.net/wp-content/uploads/2022/08/shopeepay-logo_brandlogos.net_yl7nf-512x512.png" alt="ShopeePay">
                            <span>ShopeePay</span>
                        </div>
                        <div class="payment-option" data-method="Credit Card">
                            <img src="https://cdn-icons-png.flaticon.com/512/6963/6963703.png" alt="Credit Card">
                            <span>Credit Card</span>
                        </div>
                        <div class="payment-option" data-method="Debit Card">
                            <img src="https://cdn-icons-png.flaticon.com/512/9063/9063313.png" alt="Debit Card">
                            <span>Debit Card</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button type="button" id="pay-cancel-btn" class="book-now-btn" style="background-color: grey; flex: 1;">Cancel</button>
                        <button type="button" id="pay-btn" class="book-now-btn" style="flex: 1;">Pay</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Confirmation Overlay -->
        <div id="pay-confirm-overlay" class="overlay" style="z-index: 1160;">
            <div class="overlay-container" style="height: auto; max-width: 400px; text-align: center;">
                <div class="overlay-header">
                    <h2>Confirm Payment</h2>
                </div>
                <div class="overlay-body" style="flex-direction: column; padding: 30px;">
                    <p>Are you sure you want to proceed with the payment of <strong>RM <span id="final-amount"></span></strong> via <strong><span id="final-method"></span></strong>?</p>
                    <form method="POST" action="../Global (Bridge)/payment_gateway.php" id="final-payment-form">
                        <input type="hidden" name="hall_id" id="form-hall-id">
                        <input type="hidden" name="start_date" id="form-start-date">
                        <input type="hidden" name="end_date" id="form-end-date">
                        <input type="hidden" name="payment_method" id="form-payment-method">
                        <div style="display: flex; gap: 10px; margin-top: 20px;">
                            <button type="button" id="final-cancel-btn" class="book-now-btn" style="background-color: grey; flex: 1;">Cancel</button>
                            <button type="submit" class="book-now-btn" style="flex: 1;">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Clash Error Overlay -->
        <div id="clash-overlay" class="overlay" style="z-index: 1200;">
            <div class="overlay-container" style="height: auto; max-width: 500px; text-align: center;">
                <div class="overlay-header" style="background-color: #e74c3c; border-bottom: 1px solid #c0392b;">
                    <h2 style="color: white;">Booking Failed</h2>
                    <span class="close-btn" id="clash-close" style="color: white;"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                </div>
                <div class="overlay-body" style="flex-direction: column; padding: 30px;">
                    <p>The selected dates clash with an existing booking.</p>
                    <p>Please choose different dates.</p>
                    <button id="clash-close-btn" class="book-now-btn" style="margin-top: 20px; background-color: #e74c3c; border: 1px solid #c0392b;">Close</button>
                </div>
            </div>
        </div>

        <!-- Success Overlay -->
        <div id="success-overlay" class="overlay" style="z-index: 1200;">
            <div class="overlay-container" style="height: auto; max-width: 500px; text-align: center;">
                <div class="overlay-header">
                    <h2>Booking Complete</h2>
                    <span class="close-btn" id="success-close"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                </div>
                <div class="overlay-body" style="flex-direction: column; padding: 30px;">
                    <p>Your booking has been placed successfully!</p>
                    <p>Please proceed to your history to check the approval status.</p>
                    <a href="history.php" class="book-now-btn" style="margin-top: 20px; text-decoration: none;">Go to History</a>
                </div>
            </div>
        </div>

    </div>

    <script>
        const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    </script>
    <script src="Script/halldetail.js"></script>
    <script>
        <?php if($clash_error): ?>
        document.addEventListener('DOMContentLoaded', () => {
            const clashOverlay = document.getElementById('clash-overlay');
            if (clashOverlay) {
                clashOverlay.style.display = 'flex';
                void clashOverlay.offsetWidth;
                clashOverlay.classList.add('show');
            }
            
            // Reset inputs in hall details
            document.querySelectorAll('.date-input').forEach(input => input.value = '');
            document.querySelectorAll('.single-day-check').forEach(chk => chk.checked = false);
        });
        <?php endif; ?>

        <?php if($booking_success): ?>
        document.addEventListener('DOMContentLoaded', () => {
            const successOverlay = document.getElementById('success-overlay');
            if (successOverlay) {
                successOverlay.style.display = 'flex';
                void successOverlay.offsetWidth;
                successOverlay.classList.add('show');
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>