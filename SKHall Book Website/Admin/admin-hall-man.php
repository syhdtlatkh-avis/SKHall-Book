<?php
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

// Check Admin Login
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../Client/login.php");
    exit();
}

$admin_name_raw = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : "Admin";
$admin_name = ucfirst(preg_replace('/\.admin$/', '', $admin_name_raw));

// --- Handle Delete Hall ---
if(isset($_POST['delete_hall_btn'])) {
    $id = $_POST['hall_id_delete'];
    
    // Delete images from server
    $sqlImg = "SELECT image_path FROM hall_images WHERE hall_id='$id'";
    $resImg = mysqli_query($conn, $sqlImg);
    while($rowImg = mysqli_fetch_assoc($resImg)){
        // Check if file exists and is not a placeholder/external url before deleting
        if(file_exists($rowImg['image_path']) && strpos($rowImg['image_path'], 'http') === false) {
            unlink($rowImg['image_path']);
        }
    }
    
    // Delete from Database (Cascading usually handles children, but explicit delete is safer)
    mysqli_query($conn, "DELETE FROM hall_images WHERE hall_id='$id'");
    mysqli_query($conn, "DELETE FROM bookings WHERE hall_id='$id'"); 
    $delHall = mysqli_query($conn, "DELETE FROM halls WHERE hall_id='$id'");
    
    if($delHall) {
        echo "<script>alert('Hall Deleted Successfully'); window.location.href='admin-hall-man.php';</script>";
    } else {
        echo "<script>alert('Error Deleting Hall: ".mysqli_error($conn)."');</script>";
    }
}

// --- Handle Save Hall (Add / Edit) ---
if(isset($_POST['save_hall_btn'])) {
    $edit_id = $_POST['edit_hall_id'];
    $vendor_type = $_POST['vendor_type'];
    $vendor_id = 0;

    // 1. Handle Vendor
    if($vendor_type == 'new') {
        $comp = mysqli_real_escape_string($conn, $_POST['company_name']);
        $owner = mysqli_real_escape_string($conn, $_POST['owner_name']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone_number']);
        
        $sqlV = "INSERT INTO vendors (company_name, owner_name, phone_number) VALUES ('$comp', '$owner', '$phone')";
        if(mysqli_query($conn, $sqlV)) {
            $vendor_id = mysqli_insert_id($conn);
        } else {
            die("Error creating vendor: " . mysqli_error($conn));
        }
    } else {
        $vendor_id = $_POST['existing_vendor_id'];
    }

    // 2. Handle Hall Data
    $name = mysqli_real_escape_string($conn, $_POST['hall_name']);
    $price = $_POST['price_per_day'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $addr = mysqli_real_escape_string($conn, $_POST['address']);
    $lat = !empty($_POST['latitude']) ? $_POST['latitude'] : 'NULL';
    $lng = !empty($_POST['longitude']) ? $_POST['longitude'] : 'NULL';

    $hall_id_target = 0;

    if(!empty($edit_id)) {
        // Update Existing Hall
        $sqlH = "UPDATE halls SET vendor_id='$vendor_id', hall_name='$name', description='$desc', address='$addr', price_per_day='$price', latitude=$lat, longitude=$lng WHERE hall_id='$edit_id'";
        mysqli_query($conn, $sqlH);
        $hall_id_target = $edit_id;
    } else {
        // Insert New Hall
        $sqlH = "INSERT INTO halls (vendor_id, hall_name, description, address, price_per_day, latitude, longitude) VALUES ('$vendor_id', '$name', '$desc', '$addr', '$price', $lat, $lng)";
        if(mysqli_query($conn, $sqlH)) {
            $hall_id_target = mysqli_insert_id($conn);
        } else {
            die("Error creating hall: " . mysqli_error($conn));
        }
    }

    // 3. Handle Images
    // A. Uploads from Device
    if(isset($_FILES['hall_images'])) {
        $count = count($_FILES['hall_images']['name']);
        for($i=0; $i<$count; $i++) {
            if($_FILES['hall_images']['error'][$i] == 0) {
                $tmp = $_FILES['hall_images']['tmp_name'][$i];
                $fn = basename($_FILES['hall_images']['name'][$i]);
                $target = "../Image (Global)/Uploads/" . time() . "_" . $fn; // Unique name
                if(move_uploaded_file($tmp, $target)) {
                    mysqli_query($conn, "INSERT INTO hall_images (hall_id, image_path) VALUES ('$hall_id_target', '$target')");
                }
            }
        }
    }

    // B. URLs Added
    if(isset($_POST['image_urls'])) {
        foreach($_POST['image_urls'] as $url) {
            $url = mysqli_real_escape_string($conn, $url);
            mysqli_query($conn, "INSERT INTO hall_images (hall_id, image_path) VALUES ('$hall_id_target', '$url')");
        }
    }

    // C. Deleted Images (Edit Mode)
    if(isset($_POST['deleted_images'])) {
        foreach($_POST['deleted_images'] as $delPath) {
            $delPath = mysqli_real_escape_string($conn, $delPath);
            // Try to delete file if it exists locally
            if(file_exists($delPath)) { unlink($delPath); }
            mysqli_query($conn, "DELETE FROM hall_images WHERE hall_id='$hall_id_target' AND image_path='$delPath'");
        }
    }

    echo "<script>alert('Hall Saved Successfully'); window.location.href='admin-hall-man.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKHall - Hall Management</title>
    <link rel="stylesheet" href="Style/admin-general.css">
    <link rel="stylesheet" href="Style/admin-hall-man.css">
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
            <a href="admin-booking-man.php" class="sidebar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Zm280 240q-17 0-28.5-11.5T440-440q0-17 11.5-28.5T480-480q17 0 28.5 11.5T520-440q0 17-11.5 28.5T480-400Zm-160 0q-17 0-28.5-11.5T280-440q0-17 11.5-28.5T320-480q17 0 28.5 11.5T360-440q0 17-11.5 28.5T320-400Zm320 0q-17 0-28.5-11.5T600-440q0-17 11.5-28.5T640-480q17 0 28.5 11.5T680-440q0 17-11.5 28.5T640-400ZM480-240q-17 0-28.5-11.5T440-280q0-17 11.5-28.5T480-320q17 0 28.5 11.5T520-280q0 17-11.5 28.5T480-240Zm-160 0q-17 0-28.5-11.5T280-280q0-17 11.5-28.5T320-320q17 0 28.5 11.5T360-280q0 17-11.5 28.5T320-240Zm320 0q-17 0-28.5-11.5T600-280q0-17 11.5-28.5T640-320q17 0 28.5 11.5T680-280q0 17-11.5 28.5T640-240Z"/></svg>
                Booking Management
            </a>
            <a href="admin-hall-man.php" class="sidebar-btn active">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M320-480v-80h80v80h-80Zm240 0v-80h80v80h-80ZM120-80v-320h40v-160q0-66 25-124.5t68.5-102Q297-830 355.5-855T480-880q66 0 124.5 25t102 68.5Q750-743 775-684.5T800-560v160h40v320H120Zm80-80h80v-160h-80v160Zm160 0h80v-160h-80v160ZM240-400h200v-397q-86 14-143 80.5T240-560v160Zm280 0h200v-160q0-90-57-156.5T520-797v397Zm0 240h80v-160h-80v160Zm160 0h80v-160h-80v160Z"/></svg>
                Hall Management
            </a>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <div class="title-container">
                <h2 class="title">Hall Management</h2>

                <button class="nav-btn search-btn add-hall-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M320-480v-80h80v80h-80Zm240 0v-80h80v80h-80ZM120-80v-320h40v-160q0-66 25-124.5t68.5-102Q297-830 355.5-855T480-880q66 0 124.5 25t102 68.5Q750-743 775-684.5T800-560v160h40v320H120Zm80-80h80v-160h-80v160Zm160 0h80v-160h-80v160ZM240-400h200v-397q-86 14-143 80.5T240-560v160Zm280 0h200v-160q0-90-57-156.5T520-797v397Zm0 240h80v-160h-80v160Zm160 0h80v-160h-80v160Z"/></svg>
                    Add New Hall
                </button>
            </div>
            <!-- Controls: Filter and Search -->
            <div class="controls-container">
                <!-- Filter Button and Bubble -->
                <div class="sort-wrapper">
                    <button class="nav-btn search-btn sort-toggle-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M440-160q-17 0-28.5-11.5T400-200v-240L168-736q-15-20-4.5-42t36.5-22h560q26 0 36.5 22t-4.5 42L560-440v240q0 17-11.5 28.5T520-160h-80Zm40-308 198-252H282l198 252Zm0 0Z"/></svg>
                        Filter
                    </button>
                    
                    <!-- Filter Popup Bubble -->
                    <div class="sort-bubble" id="sortBubble">
                        <form method="GET" action="">
                            <?php
                            // Preserve search query when applying filters
                            if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
                                echo '<input type="hidden" name="search" value="' . htmlspecialchars(trim($_GET['search'])) . '">';
                            }
                            ?>
                            <div class="sort-section">
                                <label>Filter by Vendor</label>
                                <div class="attribute-buttons" style="flex-direction: column; max-height: 200px; overflow-y: auto; flex-wrap: nowrap; overflow-x: hidden;">
                                    <?php
                                    // Fetch all vendors to populate the filter options
                                    $filter_v_sql = "SELECT vendor_id, company_name FROM Vendors ORDER BY company_name ASC";
                                    $filter_v_result = mysqli_query($conn, $filter_v_sql);
                                    $selected_vendors = isset($_GET['vendors']) ? $_GET['vendors'] : [];
                                    
                                    // Loop through vendors and create checkboxes
                                    while($fv = mysqli_fetch_assoc($filter_v_result)) {
                                        $isChecked = in_array($fv['vendor_id'], $selected_vendors) ? 'checked' : '';
                                        echo '<label class="radio-btn-wrapper" style="width: 100%;">';
                                        echo '<input type="checkbox" name="vendors[]" value="'.$fv['vendor_id'].'" '.$isChecked.'>';
                                        echo '<span class="radio-btn-span" style="display: block; text-align: left;">'.htmlspecialchars($fv['company_name']).'</span>';
                                        echo '</label>';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="sort-actions">
                                <a href="admin-hall-man.php" class="action-btn reset-btn" style="text-decoration: none; text-align: center;">Reset</a>
                                <button type="submit" class="action-btn apply-btn">Apply</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="search-wrapper">
                    <form method="GET" action="" class="search-form">
                        <div class="search-input-wrapper">
                            <input type="text" name="search" class="search-bar" placeholder="Search halls... (e.g. Vendor name, Hall name, Hall Address, Hall Owner)" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <span class="clear-search-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                        </div>
                        <?php
                        // Preserve vendor filter when searching
                        if (isset($_GET['vendors']) && is_array($_GET['vendors'])) {
                            foreach ($_GET['vendors'] as $vendor_id) {
                                echo '<input type="hidden" name="vendors[]" value="' . htmlspecialchars($vendor_id) . '">';
                            }
                        }
                        ?>
                        <button type="submit" class="nav-btn search-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M784-120 532-372q-30 24-69 38t-83 14q-109 0-184.5-75.5T120-580q0-109 75.5-184.5T380-840q109 0 184.5 75.5T640-580q0 44-14 83t-38 69l252 252-56 56ZM380-400q75 0 127.5-52.5T560-580q0-75-52.5-127.5T380-760q-75 0-127.5 52.5T200-580q0 75 52.5 127.5T380-400Z"/></svg>
                            Search
                        </button>
                    </form>
                </div>
            </div>

            <!-- Halls Display Area -->
            <div class="halls-display-container">
                <?php
                // --- Database Query for Halls ---
                // Base SQL query to get hall and vendor information
                $sql = "SELECT v.vendor_id, v.company_name, v.owner_name, v.phone_number, 
                               h.hall_id, h.hall_name, h.description, h.address, h.latitude, h.longitude, h.price_per_day 
                        FROM Vendors v 
                        JOIN Halls h ON v.vendor_id = h.vendor_id";

                $where_clauses = [];

                // --- Apply Filters to Query ---
                // Vendor filter: Add to WHERE clause if vendor IDs are selected
                if (isset($_GET['vendors']) && is_array($_GET['vendors']) && !empty($_GET['vendors'])) {
                    $vendor_ids = array_map('intval', $_GET['vendors']);
                    $ids_string = implode(',', $vendor_ids);
                    $where_clauses[] = "v.vendor_id IN ($ids_string)";
                }

                // Search filter: Add to WHERE clause if a search term is provided
                if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
                    $search_term_raw = trim($_GET['search']);
                    $search_term = strtolower($search_term_raw);
                    $search_term_escaped = mysqli_real_escape_string($conn, $search_term);
                    $search_clauses = [
                        "LOWER(h.hall_name) LIKE '%$search_term_escaped%'",
                        "LOWER(v.company_name) LIKE '%$search_term_escaped%'",
                        "LOWER(v.owner_name) LIKE '%$search_term_escaped%'",
                        "LOWER(h.address) LIKE '%$search_term_escaped%'",
                        "v.phone_number LIKE '%$search_term_escaped%'"
                    ];
                    $where_clauses[] = "(" . implode(" OR ", $search_clauses) . ")";
                }

                // Combine all WHERE clauses if any exist
                if (!empty($where_clauses)) {
                    $sql .= " WHERE " . implode(" AND ", $where_clauses);
                }

                // Add ordering and execute the final query
                $sql .= " ORDER BY v.vendor_id, h.hall_name";
                $result = mysqli_query($conn, $sql);

                $current_vendor_id = null;
                $is_first = true;

                // --- Loop Through Results and Display Halls ---
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        // --- Group Halls by Vendor ---
                        // Check if the vendor has changed from the previous row
                        if ($current_vendor_id !== $row['vendor_id']) {
                            if (!$is_first) {
                                echo '</div></div>'; // Close previous halls-grid and vendor-container
                            }
                            $current_vendor_id = $row['vendor_id'];
                            $is_first = false;
                            
                            // Start a new vendor container with a title
                            echo '<div class="vendor-container">';
                            echo '<h2 class="vendor-title">' . htmlspecialchars($row['company_name']) . '</h2>';
                            echo '<div class="halls-grid">';
                        }

                        // --- Fetch Images for the current hall ---
                        $hall_id = $row['hall_id'];
                        $sqlImg = "SELECT image_path FROM Hall_Images WHERE hall_id = '$hall_id'";
                        $resImg = mysqli_query($conn, $sqlImg);
                        $images = [];
                        while($imgRow = mysqli_fetch_assoc($resImg)) {
                            $images[] = $imgRow['image_path'];
                        }
                        
                        $mainImage = !empty($images) ? $images[0] : "../Image (Global)/placeholder.png";
                        
                        // --- Prepare Hall Data for JavaScript (Edit/Delete) ---
                        $hallData = $row;
                        $hallData['images'] = $images;
                        $hallJson = htmlspecialchars(json_encode($hallData), ENT_QUOTES, 'UTF-8');

                        // --- Format Phone Number ---
                        $phone = $row['phone_number'];
                        $formatted_phone = $phone; // Default
                        $digits = preg_replace('/[^0-9]/', '', $phone);
                        $length = strlen($digits);

                        if ($length == 10) { // 012-345 6789
                            $formatted_phone = substr($digits, 0, 3) . '-' . substr($digits, 3, 3) . ' ' . substr($digits, 6);
                        } elseif ($length == 11) { // 011-2345 6789
                            $formatted_phone = substr($digits, 0, 3) . '-' . substr($digits, 3, 4) . ' ' . substr($digits, 7);
                        }

                        // --- Output Hall Card ---
                        ?>
                        <div class="hall-card" data-target="overlay-<?php echo $hall_id; ?>">
                            <img src="<?php echo htmlspecialchars($mainImage); ?>" alt="Hall Image" referrerpolicy="no-referrer">
                            <div class="hall-details">
                                <h3 class="hall-name"><?php echo htmlspecialchars($row['hall_name']); ?></h3>
                                <p class="hall-desc"><?php echo htmlspecialchars($row['description']); ?></p>
                            </div>
                        </div>

                        <!-- Unique Overlay for this Hall -->
                        <div id="overlay-<?php echo $hall_id; ?>" class="overlay">
                            <div class="overlay-container">
                                <!-- Overlay Header -->
                                <div class="overlay-header">
                                    <h2><?php echo htmlspecialchars($row['hall_name']); ?> - RM<?php echo $row['price_per_day']; ?> per day</h2>
                                    <span class="close-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
                                </div>

                                <!-- Overlay Body -->
                                <div class="overlay-body">
                                    <!-- Left Panel (Images and Info) -->
                                    <div class="left-panel">
                                        <!-- Image Carousel -->
                                        <div class="overlay-carousel">
                                            <button class="carousel-btn prev-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M560-240 320-480l240-240 56 56-184 184 184 184-56 56Z"/></svg></button>
                                            <div class="carousel-images">
                                                <?php 
                                                if (empty($images)) {
                                                    echo '<img src="../Image (Global)/placeholder.png" class="carousel-img active">';
                                                } else {
                                                    foreach($images as $index => $img) {
                                                        $activeClass = ($index === 0) ? 'active' : '';
                                                        echo '<img src="'.htmlspecialchars($img).'" class="carousel-img '.$activeClass.'" referrerpolicy="no-referrer">';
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

                                        <!-- Hall Text Information -->
                                        <div class="hall-info-content">
                                            <h3><?php echo htmlspecialchars($row['hall_name']); ?></h3>
                                            <p class="hall-desc-full" data-full-text="<?php echo htmlspecialchars($row['description']); ?>"></p>
                                            <p class="info-row"><strong>Owner:</strong> <span><?php echo htmlspecialchars($row['owner_name']); ?></span></p>                                            
                                            <p class="info-row"><strong>Phone:</strong> <span><?php echo htmlspecialchars($formatted_phone); ?></span></p>
                                            <p class="info-row"><strong>Address:</strong> <span class="overlay-address" data-full-text="<?php echo htmlspecialchars($row['address']); ?>"></span></p>
                                        </div>
                                    </div>

                                    <!-- Right Panel (Map and Actions) -->
                                    <div class="right-panel">
                                        <!-- Map Container -->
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

                                        <!-- Admin Action Buttons -->
                                        <div class="admin-overlay-actions">
                                            <button class="admin-action-btn edit-hall-btn" onclick="openEditHall(<?php echo $hallJson; ?>)">Edit Hall</button>
                                            <button class="admin-action-btn delete-hall-btn" onclick="deleteHall(<?php echo $hallJson; ?>)">Delete Hall</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    echo '</div></div>'; // Close the last vendor container
                } else {
                    // Display message if no halls are found
                    echo '<p style="padding: 20px;">No halls found.</p>';
                }
                ?>
            </div>
        </main>
    </div>

    <!-- Add New Hall Overlay -->
    <div class="overlay" id="addHallOverlay">
        <div class="add-hall-container">
            <!-- Form Header -->
            <div class="overlay-header">
                <h2 id="popupTitle">Add New Hall - Step 1</h2>
                <span class="close-btn" id="closeAddHallBtn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
            </div>
            <!-- Form Body -->
            <div class="overlay-body">
                <form id="addHallForm" method="POST" action="admin-hall-man.php" enctype="multipart/form-data">
                    <input type="hidden" id="edit_hall_id" name="edit_hall_id">
                    
                    <!-- Step 1: Vendor Information -->
                    <div class="form-step active" id="step1">
                        <!-- Vendor Source Toggle -->
                        <div class="input-group">
                            <label>Vendor Source</label>
                            <div class="form-toggle-box">
                                <input type="radio" name="vendor_type" id="vendor_existing_radio" value="existing" checked onchange="toggleVendorFields()">
                                <input type="radio" name="vendor_type" id="vendor_new_radio" value="new" onchange="toggleVendorFields()">
                                <div class="toggle-labels">
                                    <label for="vendor_existing_radio" class="toggle-btn">Existing Vendor</label>
                                    <label for="vendor_new_radio" class="toggle-btn">New Vendor</label>
                                </div>
                            </div>
                        </div>

                        <!-- Existing Vendor Selection -->
                        <div id="existingVendorGroup" class="input-group">
                            <label for="existing_vendor">Select Vendor</label>
                            <select id="existing_vendor" name="existing_vendor_id" class="form-select">
                                <option value="">-- Select a Vendor --</option>
                                <?php
                                $vSql = "SELECT vendor_id, company_name FROM Vendors ORDER BY company_name ASC";
                                $vResult = mysqli_query($conn, $vSql);
                                while($vRow = mysqli_fetch_assoc($vResult)){
                                    echo '<option value="'.$vRow['vendor_id'].'">'.htmlspecialchars($vRow['company_name']).'</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <!-- New Vendor Fields -->
                        <div id="newVendorGroup" style="display: none;">
                            <div class="input-group">
                                <label for="company_name">Company Name</label>
                                <input type="text" id="company_name" name="company_name">
                            </div>
                            <div class="input-group">
                                <label for="owner_name">Owner Name</label>
                                <input type="text" id="owner_name" name="owner_name">
                            </div>
                            <div class="input-group">
                                <label for="phone_number">Phone Number</label>
                                <input type="tel" id="phone_number" name="phone_number">
                            </div>
                        </div>
                        
                        <!-- Step 1 Actions -->
                        <div class="popup-actions right-align">
                            <button type="button" class="action-btn apply-btn" onclick="nextStep(2)">Next</button>
                        </div>
                    </div>

                    <!-- Step 2: Hall Details -->
                    <div class="form-step" id="step2">
                        <div class="step-split-layout">
                            <!-- Left Column: Form Fields -->
                            <div class="step-form-column">
                                <div class="input-group"><label for="hall_name">Hall Name</label><input type="text" id="hall_name" name="hall_name"></div>
                                <div class="input-group"><label for="price_per_day">Price Per Day (RM)</label><input type="number" step="0.01" id="price_per_day" name="price_per_day"></div>
                                <div class="input-group"><label for="description">Description</label><textarea id="description" name="description" rows="3"></textarea></div>
                                <div class="input-group"><label for="address">Address</label><input type="text" id="address" name="address"></div>
                                <div class="row-group">
                                    <div class="input-group half"><label for="latitude">Latitude</label><input type="text" id="latitude" name="latitude"></div>
                                    <div class="input-group half"><label for="longitude">Longitude</label><input type="text" id="longitude" name="longitude"></div>
                                </div>
                            </div>
                            <!-- Right Column: Map Preview -->
                            <div class="step-map-column">
                                <label>Map Preview</label>
                                <iframe id="step2MapFrame" class="step-map-preview" src="about:blank" frameborder="0"></iframe>
                            </div>
                        </div>
                        <!-- Step 2 Actions -->
                        <div class="popup-actions">
                            <button type="button" class="action-btn reset-btn" onclick="prevStep(1)">Back</button>
                            <button type="button" class="action-btn apply-btn" onclick="nextStep(3)">Next</button>
                        </div>
                    </div>

                    <!-- Step 3: Images -->
                    <div class="form-step" id="step3">
                        <!-- Image Upload from Device -->
                        <div class="input-group">
                            <label for="hall_images">Upload Images from Device</label>
                            <input type="file" id="hall_images" name="hall_images[]" multiple accept="image/*">
                        </div>
                        <!-- Image Add from URL -->
                        <div class="input-group">
                            <label for="image_url">Add Image from URL</label>
                            <div class="url-input-wrapper">
                                <input type="url" id="image_url" placeholder="https://example.com/image.png">
                                <button type="button" id="add_url_btn" class="action-btn apply-btn">Add</button>
                            </div>
                        </div>
                        <!-- Image Preview Area -->
                        <div class="input-group">
                            <label>Image Preview</label>
                            <div id="image_preview" class="image-preview"></div>
                        </div>
                        <!-- Step 3 Actions -->
                        <div class="popup-actions">
                            <button type="button" class="action-btn reset-btn" onclick="prevStep(2)">Back</button>
                            <button type="submit" class="action-btn apply-btn">Save Information</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Confirmation Overlay -->
    <div class="overlay" id="confirmationOverlay">
        <div class="add-hall-container" style="max-width: 700px;">
            <!-- Confirmation Header -->
            <div class="overlay-header">
                <h2 id="confirmationTitle">Confirm Changes</h2>
                <span class="close-btn" id="closeConfirmationBtn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
            </div>
            <!-- Confirmation Body -->
            <div class="overlay-body">
                <p>Please review the changes below before confirming.</p>
                <!-- Container for Change Log -->
                <div id="changeLogContainer" class="change-log-container">
                    <!-- Change items will be injected here by JS -->
                </div>
            </div>
            <!-- Confirmation Actions -->
            <div class="popup-actions" style="padding: 20px 30px; border-top: 1px solid #eee;">
                <button type="button" class="action-btn reset-btn" id="confirmationBackBtn">Back</button>
                <button type="button" class="action-btn apply-btn" id="confirmationConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>

    <!-- Image Viewer Overlay -->
    <div id="imageViewerOverlay" class="overlay">
        <span class="close-btn" id="closeImageViewerBtn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
        <div class="viewer-content-wrapper">
            <img id="fullScreenImage" src="" alt="Full screen preview" referrerpolicy="no-referrer">
            <!-- Image Info Box -->
            <div class="viewer-info-box">
                <div class="overlay-header">
                    <h3>Image URL/Path</h3>
                    <button type="button" id="copyUrlBtn" class="copy-svg-btn" title="Copy URL">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="M360-240q-33 0-56.5-23.5T280-320v-480q0-33 23.5-56.5T360-880h360q33 0 56.5 23.5T800-800v480q0 33-23.5 56.5T720-240H360Zm0-80h360v-480H360v480ZM200-80q-33 0-56.5-23.5T120-160v-560h80v560h400v80H200Zm160-160v-480 480Z"/></svg>
                    </button>
                </div>
                <div class="overlay-body">
                    <input type="text" id="viewerUrlInput" readonly>
                </div>
            </div>
        </div>
    </div>

    <script>
  
        const loggedInAdminName = "<?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?>";
    </script>
    <script src="Script/admin-hall-main.js" defer></script>
    <script src="Script/admin-hall-form.js" defer></script>
    <script src="Script/admin-hall-validation.js" defer></script>
</body>
</html>