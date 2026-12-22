<?php
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

// Fetch current data
$sql = "SELECT * FROM Users WHERE user_id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$displayID = "#SKC" . str_pad($row['user_id'], 3, '0', STR_PAD_LEFT);

// Handle Image Display Logic
$current_image_path = $row['profile_image'];
$current_image = "https://upload.wikimedia.org/wikipedia/commons/7/7c/Profile_avatar_placeholder_large.png";
if (!empty($current_image_path)) {
    // If it's a URL or already has ../ (from Admin panel), use as is. Otherwise prepend ../
    $current_image = (strpos($current_image_path, 'http') === 0 || strpos($current_image_path, '../') === 0) 
        ? $current_image_path 
        : '../' . $current_image_path;
}

// Handle Update
if(isset($_POST['save_changes'])) {
    $new_username = $_POST['username'];

    if (strlen($new_username) > 30) {
        echo "<script>alert('Username cannot be more than 30 characters.');</script>";
    } else {
    $new_password = $_POST['password'];
    
    $new_email = $_POST['email'];
    $new_phone = $_POST['phone'];
    $image_path = $row['profile_image'];
    $is_image_changed = false;

    // Simple file upload logic
    if(isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $target_dir_for_move = "../Image (Global)/Uploads/";
        if (!file_exists($target_dir_for_move)) mkdir($target_dir_for_move, 0777, true);
        $fn = basename($_FILES['profile_image']['name']);
        $target_file_for_move = $target_dir_for_move . time() . "_" . $fn;
        if(move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file_for_move)) {
            $image_path = $target_file_for_move;
            $is_image_changed = true;
        }
    }

    $updateSql = "UPDATE Users SET username='$new_username', password='$new_password', email='$new_email', phone_number='$new_phone', profile_image='$image_path' WHERE user_id='$id'";
    if(mysqli_query($conn, $updateSql)) {
        $_SESSION['user_name'] = $new_username; // Update session data
        $_SESSION['user_image'] = $image_path; // Update session data
        echo "<script>alert('Profile Updated!'); window.location.href='profile.php?updated=true';</script>";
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

    <title>SKHall - Edit Profile</title>
    <link rel="stylesheet" href="Style/editprofile.css">
</head>
<body>

    <div class="profile-container">

        <div class="title-page">
            <span>Edit Profile</span>
        </div>

        <a href="javascript:history.back()" class="back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            Back
        </a>

        <span class="user-id">User ID: <?php echo $displayID; ?></span>

        <form method="POST" enctype="multipart/form-data">
        <div class="profile-header">
            <div class="avatar-wrapper">
                <img id="avatar-preview" src="<?php echo htmlspecialchars($current_image); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                
                <div class="edit-avatar-icon" onclick="document.getElementById('file-input').click();">
                    <svg xmlns="http://www.w3.org/2000/svg" height="18px" viewBox="0 0 24 24" width="18px" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </div>
                <input type="file" id="file-input" name="profile_image" style="display: none;" accept="image/*" onchange="previewImage(this)">
            </div>
            
            <div class="username-wrapper">
                <input type="text" name="username" class="username-input" value="<?php echo $row['username']; ?>" required maxlength="30">
                <svg class="username-edit-icon" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
            </div>
        </div>

        <div class="profile-info">
            <div class="info-item">
                <div class="label-container">
                    <label for="email" class="label">E-Mail</label>
                    <svg class="label-edit-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </div>

                <input type="email" id="email" name="email" class="info-input" value="<?php echo $row['email']; ?>" required>
            </div>

            <div class="info-item">
                <div class="label-container">
                    <label for="password" class="label">Password</label>
                    <svg class="label-edit-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </div>

                <div class="password-wrapper">
                    <input type="password" id="password" name="password" class="info-input" value="<?php echo $row['password']; ?>" required>
                    <svg id="togglePassword" class="password-toggle-icon" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 0 24 24" width="20px" fill="currentColor"><path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/></svg>
                </div>
            </div>

            <div class="info-item">

                <div class="label-container">
                    <label for="phone" class="label">Phone</label>
                    <svg class="label-edit-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </div>

                <input type="tel" id="phone" name="phone" class="info-input" value="<?php echo $row['phone_number']; ?>" required>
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

</body>
<script>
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

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</html>