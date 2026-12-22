<?php
// Main Controller for Customer Management Page.
// Connects to session and database configurations to manage customer data.
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

// Check Admin Login
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../Client/login.php");
    exit();
}

$admin_name_raw = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : "Admin";
$admin_name = ucfirst(preg_replace('/\.admin$/', '', $admin_name_raw));

// --- Handle Delete Customer ---
// Deletes a customer and their associated data (payments, bookings) from the database based on user_id.
if(isset($_POST['delete_customer_btn'])) {
    $id = $_POST['user_id_delete'];
    
    // Delete dependencies (Payments and Bookings)
    mysqli_query($conn, "DELETE FROM payments WHERE user_id='$id'");
    mysqli_query($conn, "DELETE FROM bookings WHERE user_id='$id'");
    
    $delUser = mysqli_query($conn, "DELETE FROM users WHERE user_id='$id'");
    
    if($delUser) {
        echo "<script>alert('Customer Deleted Successfully'); window.location.href='admin-customer-man.php';</script>";
    } else {
        echo "<script>alert('Error Deleting Customer: ".mysqli_error($conn)."');</script>";
    }
}

// --- Handle Add Customer ---
// Inserts a new customer record into the database after validating that the username or email doesn't already exist.
if(isset($_POST['add_customer_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    // Check for duplicates
    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE username='$username' OR email='$email'");
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username or Email already exists.');</script>";
    } else {
        $sql = "INSERT INTO users (username, password, email, phone_number) VALUES ('$username', '$password', '$email', '$phone')";
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Customer Added Successfully'); window.location.href='admin-customer-man.php';</script>";
        } else {
            echo "<script>alert('Error Adding Customer: ".mysqli_error($conn)."');</script>";
        }
    }
}

// --- Handle Edit Customer ---
// Updates existing customer details in the database. Password is only updated if a new one is provided.
if(isset($_POST['edit_customer_btn'])) {
    $id = $_POST['user_id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    
    $sql = "UPDATE users SET username='$username', email='$email', phone_number='$phone'";
    if(!empty($password)) {
        $p = mysqli_real_escape_string($conn, $password);
        $sql .= ", password='$p'";
    }
    $sql .= " WHERE user_id='$id'";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Customer Updated Successfully'); window.location.href='admin-customer-man.php';</script>";
    } else {
        echo "<script>alert('Error Updating Customer: ".mysqli_error($conn)."');</script>";
    }
}

// --- Handle Profile Picture Upload ---
// Handles the file upload for a user's profile picture, saves it to the server, and updates the database path.
if(isset($_POST['update_profile_pic_btn']) && isset($_FILES['profile_pic_upload'])) {
    $user_id = $_POST['pic_user_id'];
    if($_FILES['profile_pic_upload']['error'] == 0) {
        $tmp = $_FILES['profile_pic_upload']['tmp_name'];
        $fn = basename($_FILES['profile_pic_upload']['name']);
        $target_dir = "../Image (Global)/Uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . time() . "_" . $fn;
        
        if(move_uploaded_file($tmp, $target_file)) {
            $sql = "UPDATE users SET profile_image='$target_file' WHERE user_id='$user_id'";
            mysqli_query($conn, $sql);
            echo "<script>alert('Profile picture updated successfully.'); window.location.href='admin-customer-man.php';</script>";
        } else {
            echo "<script>alert('Error uploading file.');</script>";
        }
    }
}

// --- Handle Profile Picture Reset ---
// Resets the user's profile picture to the default placeholder image in the database.
if(isset($_POST['reset_profile_pic_btn'])) {
    $user_id = $_POST['pic_user_id'];
    $default_pic = 'https://upload.wikimedia.org/wikipedia/commons/7/7c/Profile_avatar_placeholder_large.png';
    $sql = "UPDATE users SET profile_image='$default_pic' WHERE user_id='$user_id'";
    mysqli_query($conn, $sql);
    echo "<script>alert('Profile picture reset successfully.'); window.location.href='admin-customer-man.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKHall - Customer Management</title>
    <link rel="stylesheet" href="style/admin-general.css">
    <link rel="stylesheet" href="style/admin-customer-man.css">
</head>
<body>

    <!-- Header / Top Navbar  -->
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

            <a href="admin-customer-man.php" class="sidebar-btn active">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z"/></svg>
                Customer Management
            </a>

            <a href="admin-booking-man.php" class="sidebar-btn">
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
                <h2 class="title">Customer Management</h2>
                <button class="nav-btn search-btn add-customer-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="M720-400v-120H600v-80h120v-120h80v120h120v80H800v120h-80Zm-360-80q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM40-160v-112q0-34 17.5-62.5T104-378q62-31 126-46.5T360-440q66 0 130 15.5T616-378q29 15 46.5 43.5T680-272v112H40Z"/></svg>
                    Add New Customer
                </button>
            </div>

            <div class="controls-container">
                <div class="sort-wrapper">
                    <button class="nav-btn search-btn sort-toggle-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M440-160q-17 0-28.5-11.5T400-200v-240L168-736q-15-20-4.5-42t36.5-22h560q26 0 36.5 22t-4.5 42L560-440v240q0 17-11.5 28.5T520-160h-80Zm40-308 198-252H282l198 252Zm0 0Z"/></svg>
                        Sort
                    </button>
                    
                    <div class="sort-bubble" id="sortBubble">
                        <form method="GET" action="admin-customer-man.php">
                        <div class="sort-section">
                            <label>Search Attribute</label>
                            <div class="attribute-buttons">
                                <label class="radio-btn-wrapper">
                                    <input type="radio" name="search_attr" value="user_id" checked>
                                    <span class="radio-btn-span">User ID</span>
                                </label>
                                <label class="radio-btn-wrapper">
                                    <input type="radio" name="search_attr" value="username">
                                    <span class="radio-btn-span">Username</span>
                                </label>
                                <label class="radio-btn-wrapper">
                                    <input type="radio" name="search_attr" value="email">
                                    <span class="radio-btn-span">Email</span>
                                </label>
                                <label class="radio-btn-wrapper">
                                    <input type="radio" name="search_attr" value="phone_number">
                                    <span class="radio-btn-span">Phone Number</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="sort-section" style="margin-top: 15px;margin-bottom: 15px;">
                            <label>Sort By</label>
                            <div class="sort-buttons">
                                <label class="radio-btn-wrapper">
                                    <input type="radio" name="sort_order" value="ASC" checked>
                                    <span class="sort-btn-span">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-528 296-344l-56-56 240-240 240 240-56 56-184-184Z"/></svg>
                                        ASC
                                    </span>
                                </label>
                                <label class="radio-btn-wrapper">
                                    <input type="radio" name="sort_order" value="DESC">
                                    <span class="sort-btn-span">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="currentColor"><path d="M480-344 240-584l56-56 184 184 184-184 56 56-240 240Z"/></svg>
                                        DESC
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="sort-actions">
                            <a href="admin-customer-man.php" class="action-btn reset-btn" style="text-decoration: none; text-align: center;">Reset</a>
                            <button type="submit" class="action-btn apply-btn">Apply</button>
                        </div>
                        </form>
                    </div>
                </div>

                <div class="search-wrapper">
                    <form method="GET" action="admin-customer-man.php" class="search-form" style="display: flex; flex: 1; gap: 5px;">
                        <div class="search-input-wrapper" style="position: relative; flex: 1; display: flex; align-items: center;">
                            <input type="text" name="search" class="search-bar" placeholder="Search customers... (e.g. User ID, Username, Email, Phone Number)" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding-right: 30px;">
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
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th data-column="user_id">User ID <span class="sort-icon-container"></span></th>
                            <th data-column="username">Username <span class="sort-icon-container"></span></th>
                            <th data-column="password">Password</th>
                            <th data-column="email">Email <span class="sort-icon-container"></span></th>
                            <th data-column="phone_number">Phone Number <span class="sort-icon-container"></span></th>
                            <th data-column="profile_image">Profile Picture</th>
                            <th data-column="action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetches customer data from the database, applying search filters and sorting order dynamically.
                        $sql = "SELECT user_id, username, email, phone_number, profile_image FROM Users";
                        $whereClauses = [];

                        if(isset($_GET['search']) && !empty(trim($_GET['search']))) {
                            $s = mysqli_real_escape_string($conn, trim($_GET['search']));
                            $whereClauses[] = "(user_id LIKE '%$s%' OR username LIKE '%$s%' OR email LIKE '%$s%' OR phone_number LIKE '%$s%')";
                        }

                        if(!empty($whereClauses)) {
                            $sql .= " WHERE " . implode(" AND ", $whereClauses);
                        }

                        // Sorting
                        $sortAttr = isset($_GET['search_attr']) ? $_GET['search_attr'] : 'user_id';
                        $sortOrder = isset($_GET['sort_order']) ? $_GET['sort_order'] : 'ASC';
                        
                        // Whitelist columns to prevent SQL injection
                        $allowedAttrs = ['user_id', 'username', 'email', 'phone_number'];
                        if(!in_array($sortAttr, $allowedAttrs)) $sortAttr = 'user_id';
                        if($sortOrder !== 'DESC') $sortOrder = 'ASC';

                        $sql .= " ORDER BY $sortAttr $sortOrder";

                        $result = mysqli_query($conn, $sql);
                        if(mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                $formatted_phone = substr($row['phone_number'], 0, 3) . "-" . trim(chunk_split(substr($row['phone_number'], 3), 4, " "));
                                $profile_pic = !empty($row['profile_image']) ? $row['profile_image'] : 'https://upload.wikimedia.org/wikipedia/commons/7/7c/Profile_avatar_placeholder_large.png';
                                echo "<tr>";
                                echo "<td>" . $row['user_id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td>••••••••</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($formatted_phone) . "</td>";
                                echo "<td class='pic-cell'><button class='view-pic-btn' data-user-id='" . $row['user_id'] . "' data-profile-image='" . htmlspecialchars($profile_pic) . "'>View</button></td>";
                                echo "<td class='action-cell'>
                                        <button class='edit-btn'>Edit</button>
                                        <button class='delete-btn'>Delete</button>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>No customers found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="pic-bubble" id="picBubble">
                <img src="" alt="User Avatar" class="pic-bubble-avatar">
                <form id="picForm" method="POST" action="admin-customer-man.php" enctype="multipart/form-data" style="width: 100%; display: flex; flex-direction: column; align-items: center; gap: 10px;">
                    <input type="hidden" name="pic_user_id" id="pic_user_id_input">
                    <input type="file" name="profile_pic_upload" id="profile_pic_upload" style="display: none;" accept="image/*">
                    <div class="pic-bubble-actions">
                        <button type="submit" name="reset_profile_pic_btn" value="true" class="action-btn reset-pic-btn">Reset</button>
                        <button type="button" class="action-btn change-pic-btn">Change</button>
                    </div>
                </form>
            </div>

        </main>
    </div>

    <div class="overlay" id="addCustomerOverlay">
        <div class="overlay-container">
            <div class="overlay-header">
                <h2>Add New Customer</h2>
                <span class="close-btn" id="closePopupBtn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
            </div>
            <div class="overlay-body">
                <form id="addCustomerForm" method="POST" action="admin-customer-man.php" novalidate>
                    <input type="hidden" name="add_customer_btn" value="true">
                    <div class="input-group">
                        <label for="popup-username">Username</label>
                        <input type="text" id="popup-username" name="username" required pattern="[a-zA-Z0-9]+" title="Username can only contain letters and numbers">
                    </div>
                    <div class="input-group">
                        <label for="popup-email">E-mail</label>
                        <input type="email" id="popup-email" name="email" required>
                    </div>
                    <div class="input-group">
                        <label for="popup-password">Password</label>
                        <input type="password" id="popup-password" name="password" required>
                    </div>
                    <div class="input-group">
                        <label for="popup-verify">Verify Password</label>
                        <input type="password" id="popup-verify" name="verify-password" required>
                    </div>
                    <div class="input-group">
                        <label for="popup-phone">Phone Number</label>
                        <input type="tel" id="popup-phone" name="phone" required>
                    </div>
                    <div class="popup-actions">
                        <button type="button" class="action-btn reset-btn" id="cancelPopupBtn">Cancel</button>
                        <button type="submit" class="action-btn apply-btn">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="overlay" id="editCustomerOverlay">
        <div class="overlay-container">
            <div class="overlay-header">
                <h2>Edit Customer</h2>
                <span class="close-btn" id="closeEditPopupBtn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/></svg></span>
            </div>
            <div class="overlay-body">
                <form id="editCustomerForm" method="POST" action="admin-customer-man.php" novalidate>
                    <input type="hidden" name="edit_customer_btn" value="true">
                    <input type="hidden" id="edit-popup-userid" name="user_id">
                    <div class="input-group">
                        <label for="edit-popup-username">Username</label>
                        <input type="text" id="edit-popup-username" name="username" required pattern="[a-zA-Z0-9]+" title="Username can only contain letters and numbers">
                    </div>
                    <div class="input-group">
                        <label for="edit-popup-email">E-mail</label>
                        <input type="email" id="edit-popup-email" name="email" required>
                    </div>
                    <div class="input-group">
                        <label for="edit-popup-password">Password (Leave blank to keep current)</label>
                        <input type="password" id="edit-popup-password" name="password">
                    </div>
                    <div class="input-group">
                        <label for="edit-popup-verify">Verify Password</label>
                        <input type="password" id="edit-popup-verify" name="verify-password">
                    </div>
                    <div class="input-group">
                        <label for="edit-popup-phone">Phone Number</label>
                        <input type="tel" id="edit-popup-phone" name="phone" required>
                    </div>
                    <div class="popup-actions">
                        <button type="button" class="action-btn reset-btn" id="cancelEditPopupBtn">Cancel</button>
                        <button type="submit" class="action-btn apply-btn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Pass PHP variables to JavaScript
        const loggedInAdminName = "<?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?>";
    </script>
    <script src="Script/admin-customer-form.js" defer></script>
    <script src="Script/admin-customer-main.js" defer></script>
    <script src="Script/admin-customer-validation.js" defer></script>
</body>
</html>