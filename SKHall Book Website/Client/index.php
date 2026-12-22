<?php
include("../Global (Bridge)/session_config.php");
include("../Global (Bridge)/db_connect.php");
?>
<!DOCTYPE html>

<html>
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SKHall - Reserve the Right Place for Your Memorable Moments</title>

    <link rel="stylesheet" href="Style/general.css">
    <link rel="stylesheet" href="Style/index.css">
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
                    <input type="text" name="search" class="search-bar" placeholder="Search Halls... (e.g. Hall Name, Hall Vendor, Hall Owner, Hall Address)">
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

    <!-- Hero Section with Background Video -->
    <header class="hero-section">
        <div class="video-background">
            <iframe src="https://www.youtube.com/embed/W0LHTWG-UmQ?controls=0&autoplay=1&mute=1&loop=1&playlist=W0LHTWG-UmQ&showinfo=0&rel=0&iv_load_policy=3&disablekb=1&modestbranding=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>SKHall</h1>
            <h2>Setepat Kelantan Hall</h2>
            <p>Reserve the Right Place for Your Memorable Moments. Experience luxury and comfort in the heart of Kelantan.</p>
            <a href="browse.php" class="cta-btn">Book Now</a>
        </div>
    </header>

    <!-- Info / Advertisement Section -->
    <section class="info-section">
        <div class="info-text">
            <h3>A Venue Like No Other</h3>
            <p>Whether you are planning a grand wedding, a corporate seminar, or an intimate family gathering, SKHall offers the perfect blend of traditional Kelantanese hospitality and modern elegance.</p>
            <p>Our halls are equipped with state-of-the-art facilities to ensure your event runs smoothly. Browse our selection today and find the space that speaks to you.</p>
        </div>
        <div class="info-video">
            <iframe src="https://www.youtube.com/embed/0DFPLN0WhwI?si=cwC4qIjBiWaY3_rZ" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </section>

    <iframe id="radio-player"
        width="0" 
        height="0" 
        src="https://www.youtube.com/embed/jfKfPfyJRdk?enablejsapi=1&autoplay=1" 
        frameborder="0" 
        allow="autoplay; encrypted-media">
    </iframe>

    <div id="radio-control-ui" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; background: white; padding: 10px 15px; border-radius: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.2); display: flex; align-items: center; gap: 10px; cursor: pointer; border: 1px solid #ccc;">
        <div id="play-icon" style="display: none;">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#0d563f"><path d="M320-200v-560l440 280-440 280Z"/></svg>
        </div>
        <div id="pause-icon">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#0d563f"><path d="M560-200v-560h160v560H560Zm-320 0v-560h160v560H240Z"/></svg>
        </div>
        <span style="font-weight: bold; color: #0d563f; font-family: 'Tenor Sans', sans-serif;">Radio</span>
    </div>

    <script>
        var tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

        var player;
        function onYouTubeIframeAPIReady() {
            player = new YT.Player('radio-player', {
                events: {
                    'onReady': onPlayerReady,
                    'onStateChange': onPlayerStateChange
                }
            });
        }

        function onPlayerReady(event) {
            event.target.playVideo();
        }

        function onPlayerStateChange(event) {
            const playIcon = document.getElementById('play-icon');
            const pauseIcon = document.getElementById('pause-icon');
            if (event.data == YT.PlayerState.PLAYING) {
                playIcon.style.display = 'none';
                pauseIcon.style.display = 'block';
            } else {
                playIcon.style.display = 'block';
                pauseIcon.style.display = 'none';
            }
        }

        document.getElementById('radio-control-ui').addEventListener('click', () => {
            if (player && player.getPlayerState) {
                const state = player.getPlayerState();
                if (state === YT.PlayerState.PLAYING) {
                    player.pauseVideo();
                } else {
                    player.playVideo();
                }
            }
        });
    </script>

</body>
</html>