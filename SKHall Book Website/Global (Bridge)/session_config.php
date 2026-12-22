<?php
// Configures and starts the PHP session for user authentication state.
// Manages session cookies and handles temporary session logic for security.
session_set_cookie_params(0);
session_start();

// Global check: If user is logged in temporarily, ensure browser session is active via JS
// This handles the "Browser Close" logout scenario reliably
if (!isset($_GET['logout']) && (isset($_SESSION['user_id']) || isset($_SESSION['admin_id']))) {
    if (isset($_SESSION['is_temporary']) && $_SESSION['is_temporary']) {
        echo '<script>
            if (!sessionStorage.getItem("session_active")) {
                window.location.href = "../Client/login.php?logout=true";
            }
        </script>';
    }
}
?>