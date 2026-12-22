<?php
// Manages the Admin Profile page, allowing admins to view and update their credentials.
// Connects to the database to fetch and update admin details.
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

// Check Admin Login
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../Client/login.php");
    exit();
}

$id = $_SESSION['admin_id'];

// Fetch current data
// Retrieves the logged-in admin's details to pre-fill the form.
$sql = "SELECT * FROM Admins WHERE admin_id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$displayID = "#SKA" . str_pad($row['admin_id'], 3, '0', STR_PAD_LEFT);
$display_username = preg_replace('/\.admin$/', '', $row['username']);

// Handle Update
// Processes the form submission to update the admin's username and password.
if(isset($_POST['save_changes'])) {
    $new_username_input = $_POST['username'];
    $new_password = $_POST['password'];
    $new_username_db = $new_username_input . '.admin';

    // Basic validation
    if (empty($new_username_input) || empty($new_password)) {
        echo "<script>alert('Username and password cannot be empty.');</script>";
    } elseif (strlen($new_username_input) > 44) {
        echo "<script>alert('Username cannot be more than 44 characters.');</script>";
    } else {
        $updateSql = "UPDATE Admins SET username='$new_username_db', password='$new_password' WHERE admin_id='$id'";
        if(mysqli_query($conn, $updateSql)) {
            $_SESSION['admin_name'] = $new_username_db; // Update session data
            echo "<script>alert('Profile Updated!'); window.history.back();</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKHall - Edit Admin Profile</title>
    <link rel="stylesheet" href="Style/adminprofile.css">
</head>
<body>

    <!-- Main Profile Container -->
    <div class="profile-container">

        <div class="title-page">
            <span>Edit Profile</span>
        </div>

        <a href="javascript:history.back()" class="back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            Back
        </a>

        <span class="user-id">Admin ID: <?php echo $displayID; ?></span>

        <!-- Profile Edit Form -->
        <form method="POST">
            <div class="profile-header">
                <div class="username-wrapper" style="margin-top: 30px;">
                    <input type="text" name="username" class="username-input" value="<?php echo htmlspecialchars($display_username); ?>" required maxlength="44">
                    <svg class="username-edit-icon" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </div>
            </div>

            <div class="profile-info">
                <div class="info-item">
                    <div class="label-container">
                        <label for="password" class="label">Password</label>
                        <svg class="label-edit-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                    </div>

                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" class="info-input" value="<?php echo htmlspecialchars($row['password']); ?>" required>
                        <svg id="togglePassword" class="password-toggle-icon" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/></svg>
                    </div>
                </div>
            </div>

            <div class="action-group">
                <a href="javascript:history.back()" class="btn cancel-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                    Cancel
                </a>
                
                <button type="submit" name="save_changes" class="btn save-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
                    Save
                </button>
            </div>
        </form>
    </div>

    <!-- Logout Button & Overlay -->
    <a href="#" onclick="showLogoutPopup(event)" style="text-decoration: none;">
        <button class="btn logout-btn-corner">
            <svg xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
            Logout
        </button>
    </a>

    <!-- Logout Confirmation Overlay -->
    <div id="logoutOverlay" class="overlay">
        <div class="overlay-content">
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to log out?</p>
            <div class="overlay-actions">
                <button class="btn cancel-btn" onclick="closeLogoutPopup()">Cancel</button>
                <a href="../Client/login.php?logout=true" class="btn save-btn" style="text-decoration: none;">Logout</a>
            </div>
        </div>
    </div>

</body>
<script>
    // Toggles password visibility between text and dots.
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        // toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // toggle the icon
        if (type === 'text') {
            this.innerHTML = '<path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>';
        } else {
            this.innerHTML = '<path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>';
        }

        password.focus();
        const len = password.value.length;
        password.setSelectionRange(len, len);
    });

    // Manages the visibility of the Logout Confirmation Popup.
    function showLogoutPopup(e) {
        e.preventDefault();
        document.getElementById('logoutOverlay').style.display = 'flex';
    }

    function closeLogoutPopup() {
        document.getElementById('logoutOverlay').style.display = 'none';
    }

    window.onclick = function(event) {
        const overlay = document.getElementById('logoutOverlay');
        if (event.target == overlay) {
            closeLogoutPopup();
        }
    }
</script>
</html>