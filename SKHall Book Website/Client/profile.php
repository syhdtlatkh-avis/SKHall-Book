<?php
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

// Check login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

$sql = "SELECT * FROM Users WHERE user_id = '$id'";
$result = mysqli_query($conn, $sql);
$userData = mysqli_fetch_assoc($result);
$displayID = "#SKC" . str_pad($userData['user_id'], 3, '0', STR_PAD_LEFT);

$image_path = $userData['profile_image'];
$image = "https://upload.wikimedia.org/wikipedia/commons/7/7c/Profile_avatar_placeholder_large.png";
if (!empty($image_path)) {
    $image = (strpos($image_path, 'http') === 0 || strpos($image_path, '../') === 0) 
        ? $image_path 
        : "../" . $image_path;
}

// Format Phone Number
$formattedPhone = substr($userData['phone_number'], 0, 3) . "-" . trim(chunk_split(substr($userData['phone_number'], 3), 4, " "));

// Handle Delete Account
if(isset($_POST['delete_account'])) {
    if (isset($_POST['confirm_password']) && $_POST['confirm_password'] === $userData['password']) {
        // Delete dependencies (Payments and Bookings) first
        mysqli_query($conn, "DELETE FROM payments WHERE user_id = '$id'");
        mysqli_query($conn, "DELETE FROM bookings WHERE user_id = '$id'");

        $delSql = "DELETE FROM Users WHERE user_id = '$id'";
        if(mysqli_query($conn, $delSql)) {
            session_destroy();
            echo "<script>alert('Account Deleted Successfully.'); window.location.href='index.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Incorrect password. Account deletion cancelled.');</script>";
    }
}

$back_url = "javascript:history.back()";
if(isset($_GET['updated']) && $_GET['updated'] == 'true') {
    $back_url = "javascript:history.go(-3)";
}
?>
<!DOCTYPE html>

<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SKHall - My Profile</title>
    <link rel="stylesheet" href="Style/profile.css">
</head>
<body>

    <div class="profile-container">

        <div class="title-page">
            <span>My Profile</span>
        </div>

        <a href="history.php" class="history-link">
            <span><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#FFFFFF"><path d="M480-120q-138 0-240.5-91.5T122-440h82q14 104 92.5 172T480-200q117 0 198.5-81.5T760-480q0-117-81.5-198.5T480-760q-69 0-129 32t-101 88h110v80H120v-240h80v94q51-64 124.5-99T480-840q75 0 140.5 28.5t114 77q48.5 48.5 77 114T840-480q0 75-28.5 140.5t-77 114q-48.5 48.5-114 77T480-120Zm112-192L440-464v-216h80v184l128 128-56 56Z"/></svg>
            My History</span>
        </a>

        <a href="<?php echo $back_url; ?>" class="back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            Back
        </a>

        <span class="user-id">User ID: <?php echo $displayID; ?></span>

        <div class="profile-header">
            <div class="avatar-wrapper">
                <img src="<?php echo $image; ?>" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
            </div>

            <span class="username"><?php echo ucfirst($userData['username']); ?></span>
        </div>

        <div class="profile-info">

            <div class="info-item">
                <span class="label">E-Mail</span>
                <span class="value"><?php echo $userData['email']; ?></span>
            </div>

            <div class="info-item">
                <span class="label">Password</span>
                <span class="value">●●●●●●●●</span>
            </div>

            <div class="info-item">
                <span class="label">Phone</span>
                <span class="value"><?php echo $formattedPhone; ?></span>
            </div>
        </div>

        <div class="action-group">
            
            <a href="editprofile.php">
                <button class="btn edit-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                    Edit Profile
                </button>
            </a>
            
            <a href="#" onclick="showLogoutPopup(event)" style="text-decoration: none;">
                <button class="btn logout-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Logout
                </button>
            </a>
        </div>
    </div>

    <form id="delete-form" method="POST" onsubmit="return confirmDeletion()">
        <button type="submit" name="delete_account" class="btn delete-btn">
            <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
            Delete Account
        </button>
    </form>

    <!-- Logout Confirmation Overlay -->
    <div id="logoutOverlay" class="overlay">
        <div class="overlay-content">
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to log out?</p>
            <div class="overlay-actions">
                <button class="btn cancel-btn" onclick="closeLogoutPopup()">Cancel</button>
                <a href="login.php?logout=true" class="btn logout-confirm-btn" style="text-decoration: none;">Logout</a>
            </div>
        </div>
    </div>

</body>
<script>
    function confirmDeletion() {
        if (!confirm('Are you sure you want to delete your account?')) {
            return false;
        }
        if (!confirm('This action is permanent and cannot be undone. Are you absolutely sure?')) {
            return false;
        }
        let password = prompt("Please type your password to confirm deletion:");
        if (password !== null && password !== "") {
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = "confirm_password";
            input.value = password;
            document.getElementById("delete-form").appendChild(input);
            return true;
        }
        return false;
    }

    function showLogoutPopup(e) {
        e.preventDefault();
        document.getElementById('logoutOverlay').style.display = 'flex';
    }

    function closeLogoutPopup() {
        document.getElementById('logoutOverlay').style.display = 'none';
    }

    window.addEventListener('click', function(event) {
        const overlay = document.getElementById('logoutOverlay');
        if (event.target == overlay) {
            closeLogoutPopup();
        }
    });
</script>
</html>