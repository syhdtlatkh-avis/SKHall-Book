<?php
include("../Global (Bridge)/db_connect.php");
include("../Global (Bridge)/session_config.php");

// Handle Logout
if(isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    echo "<script>sessionStorage.removeItem('session_active'); window.location.href='index.php';</script>";
    exit();
}

$signupErr = "";
$signupErrField = "";
$login_credential_val = "";
$loginErr = "";
$loginErrField = "";
$signup_username_val = "";
$signup_email_val = "";
$signup_phone_val = "";
$signup_password_val = "";

// Handle Login
if(isset($_POST['login_btn'])) {
    $credential = $_POST['email']; // Can be email or username
    $password = $_POST['password'];
    $remember = isset($_POST['remember-me']);

    // Optimization: Check for .admin suffix
    // If username ends with .admin, ONLY check Admin table. Otherwise, ONLY check User table.
    $isAdminLogin = (substr($credential, -6) === '.admin');

    if ($isAdminLogin) {
        // Check Admin (by Username)
        $sqlAdmin = "SELECT * FROM Admins WHERE username='$credential'";
        $queryAdmin = mysqli_query($conn, $sqlAdmin);

        if(mysqli_num_rows($queryAdmin) > 0) {
            $row = mysqli_fetch_assoc($queryAdmin);
            if($row['password'] == $password) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['admin_name'] = $row['username'];
                $_SESSION['is_temporary'] = !$remember;

                if($remember) {
                    $params = session_get_cookie_params();
                    setcookie(session_name(), session_id(), time() + (86400 * 90), $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
                } else {
                    $params = session_get_cookie_params();
                    setcookie(session_name(), session_id(), 0, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
                }
                echo "<script>sessionStorage.setItem('session_active', 'true'); alert('Login Successful!'); window.location.href='../admin/admin.php';</script>";
                exit();
            } else {
                $login_credential_val = ""; // Clear all inputs on wrong admin password
                $loginErr = "Invalid email/username.";
                $loginErrField = "login-email";
            }
        } else {
            $loginErr = "Invalid admin username.";
            $loginErrField = "login-email";
        }
    } else {
        // Check User (detect email or username)
        if (strpos($credential, '@') !== false) {
            $sqlUser = "SELECT * FROM Users WHERE email='$credential'";
        } else {
            $sqlUser = "SELECT * FROM Users WHERE username='$credential'";
        }
        $queryUser = mysqli_query($conn, $sqlUser);

        if(mysqli_num_rows($queryUser) > 0) {
            $row = mysqli_fetch_assoc($queryUser);
            if($row['password'] == $password) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['user_name'] = $row['username'];
                $_SESSION['user_image'] = $row['profile_image'];
                $_SESSION['is_temporary'] = !$remember;

                if($remember) {
                    // Extend session cookie lifetime to 3 months (90 days)
                    $params = session_get_cookie_params();
                    setcookie(session_name(), session_id(), time() + (86400 * 90), $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
                } else {
                    // If not remembered, ensure cookie expires at end of session
                    $params = session_get_cookie_params();
                    setcookie(session_name(), session_id(), 0, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
                }
                echo "<script>sessionStorage.setItem('session_active', 'true'); alert('Login Successful!'); window.location.href='index.php';</script>";
                exit();
            } else {
                $login_credential_val = $credential;
                $loginErr = "Invalid password.";
                $loginErrField = "login-password";
            }
        } else {
            $loginErr = "Invalid email/username.";
            $loginErrField = "login-email";
        }
    }
}

// Handle Signup
if(isset($_POST['signup_btn'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $verify_password = $_POST['verify-password'];
    $phone = $_POST['phone'];

    // Preserve inputs by default
    $signup_username_val = $username;
    $signup_email_val = $email;
    $signup_phone_val = $phone;
    $signup_password_val = $password;

    if ($password !== $verify_password) {
        $signupErr = "Passwords do not match";
        $signupErrField = "signup-verify";
    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
        $signupErr = "Username can only contain letters and numbers";
        $signupErrField = "signup-username";
        $signup_username_val = "";
    } else {
        // Check if Email or Username exists
        $checkSql = "SELECT * FROM Users WHERE email='$email' OR username='$username'";
        $checkQuery = mysqli_query($conn, $checkSql);

        if(mysqli_num_rows($checkQuery) > 0) {
            $row = mysqli_fetch_assoc($checkQuery);
            if($row['email'] == $email) {
                $signupErr = "Email already exists";
                $signupErrField = "signup-email";
                $signup_email_val = ""; // Clear email
            } else {
                $signupErr = "Username already exists";
                $signupErrField = "signup-username";
                $signup_username_val = ""; // Clear username
            }
        } else {
            $insertSql = "INSERT INTO Users (username, password, email, phone_number) VALUES ('$username', '$password', '$email', '$phone')";
            if(mysqli_query($conn, $insertSql)) {
                echo "<script>alert('Sign Up Successful! Please Login.');</script>";
                // Clear all on success
                $signup_username_val = "";
                $signup_email_val = "";
                $signup_phone_val = "";
                $signup_password_val = "";
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>

<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SKHall - Login / Sign Up</title>
    <link rel="stylesheet" href="Style/login.css">
</head>
<body>

    <div class="login-container">

        <div class="title-page">
            <span>Login / Sign Up</span>
        </div>

        <a href="javascript:history.back()" class="back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="currentColor"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            Back
        </a>

        <div class="logo">
            <a href="index.php">
                <img src="../Image (Global)/SKHall Logo Cropped.png" alt="SKHall Logo">
            </a>
        </div>

        <div class="toggle-box">
            
            <input type="radio" name="toggle-type" id="login-radio" checked>
            <input type="radio" name="toggle-type" id="signup-radio">
            <div class="toggle-labels">
                <label for="login-radio" class="toggle-btn">Login</label>
                <label for="signup-radio" class="toggle-btn">Sign Up</label>
            </div>

            <div class="form-content login-form">
                <form action="" method="POST">

                    <div class="input-group">
                        <label for="login-email">E-mail / Username</label>
                        <input type="text" id="login-email" name="email" value="<?php echo htmlspecialchars($login_credential_val); ?>" required>
                    </div>

                    <div class="input-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="password" required>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="remember-me" name="remember-me">
                        <label for="remember-me">Remember me</label>
                    </div>

                    <button type="submit" name="login_btn" class="submit-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="M480-120v-80h280v-560H480v-80h280q33 0 56.5 23.5T840-760v560q0 33-23.5 56.5T760-120H480Zm-80-160-55-58 102-102H120v-80h327L345-622l55-58 200 200-200 200Z"/></svg>
                        Login</button>
                </form>
            </div>

            <div class="form-content signup-form">
                <form action="" method="POST">

                    <div class="input-group">
                        <label for="signup-username">Username</label>
                        <input type="text" id="signup-username" name="username" value="<?php echo htmlspecialchars($signup_username_val); ?>" required>
                    </div>

                    <div class="input-group">
                        <label for="signup-email">E-mail</label>
                        <input type="email" id="signup-email" name="email" value="<?php echo htmlspecialchars($signup_email_val); ?>" required>
                    </div>

                    <div class="input-group">
                        <label for="signup-password">Password</label>
                        <input type="password" id="signup-password" name="password" value="<?php echo htmlspecialchars($signup_password_val); ?>" required>
                    </div>

                    <div class="input-group">
                        <label for="signup-verify">Verify Password</label>
                        <input type="password" id="signup-verify" name="verify-password" required>
                    </div>

                    <div class="input-group">
                        <label for="signup-phone">Phone Number</label>
                        <input type="tel" id="signup-phone" name="phone" value="<?php echo htmlspecialchars($signup_phone_val); ?>" required>
                    </div>

                    <button type="submit" name="signup_btn" class="submit-btn" style="margin-top: 20px;"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentColor"><path d="M720-400v-120H600v-80h120v-120h80v120h120v80H800v120h-80Zm-360-80q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM40-160v-112q0-34 17.5-62.5T104-378q62-31 126-46.5T360-440q66 0 130 15.5T616-378q29 15 46.5 43.5T680-272v112H40Z"/></svg>
                        Sign Up</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const password = document.getElementById("signup-password");
        const verifyPassword = document.getElementById("signup-verify");

        function validatePassword(){
            if(password.value !== verifyPassword.value) {
                verifyPassword.setCustomValidity("Passwords do not match");
            } else {
                verifyPassword.setCustomValidity('');
            }
        }

        password.onchange = validatePassword;
        verifyPassword.oninput = validatePassword;

        // PHP Error Handling for Signup
        <?php if($signupErr != "") { ?>
            // Switch to signup tab
            document.getElementById('signup-radio').checked = true;
            
            // Set custom validity
            const errorField = document.getElementById("<?php echo $signupErrField; ?>");
            if(errorField) {
                errorField.setCustomValidity("<?php echo $signupErr; ?>");
                errorField.reportValidity();
                errorField.oninput = function() {
                    this.setCustomValidity('');
                };
            }
        <?php } ?>

        // PHP Error Handling for Login
        <?php if($loginErr != "") { ?>
            document.getElementById('login-radio').checked = true;
            
            const loginErrorField = document.getElementById("<?php echo $loginErrField; ?>");
            if(loginErrorField) {
                loginErrorField.setCustomValidity("<?php echo $loginErr; ?>");
                loginErrorField.reportValidity();
                loginErrorField.oninput = function() {
                    this.setCustomValidity('');
                };
            }
        <?php } ?>
    </script>
</body>
</html>