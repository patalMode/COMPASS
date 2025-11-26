<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: LoginUI.php");
    exit();
}

// Add cache control headers to prevent back button after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Database connection for fetching user schedules
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "useraccountsdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user's upcoming trip schedules (limit to 3 most recent)
$session_username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT * FROM trip_schedules WHERE username = ? AND trip_date >= CURDATE() ORDER BY trip_date ASC, trip_time ASC LIMIT 3");
$stmt->bind_param("s", $session_username);
$stmt->execute();
$result = $stmt->get_result();
$upcoming_schedules = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Compass</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="CompassHome.css">
<!-- site icon -->
<link rel="icon" href="assets/compass.jpg" type="image/jpeg">
<!-- google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="video-section">
            <video autoplay loop muted>
                <source src="assets/bgVid.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <div class="content-section">
            <div class="header-section">
                <h2 style="margin: 0; padding: 0; color: #993300;"><a href="#" class="compass-link">COMPASS</a></h2>
                <a href="Logout.php" class="logout-button">LOGOUT</a>
            </div>
            <div class="welcome-content">
                <h1 style="font-weight: 500; font-size: 36px;">YOUR GUIDE TO EXTRAORDINARY ADVENTURE TRAVEL EXPERIENCES AROUND THE WORLD <img src="assets/compass.jpg" alt="Compass Icon" style="width: 30px; height: 30px; vertical-align: middle;"></h1>
                <h3 style="font-weight: 500;">Discover exciting destinations and plan your next journey with us.</h3>
            </div>              <div class="button-container">
                <a href="./TripPlanner.php" class="nav-button">TRIP PLANNER</a>
                <a href="./Destinations.php" class="nav-button">DESTINATIONS</a>
                <a href="./TravelLog.php" class="nav-button">TRAVEL LOGS</a>
            </div>            <div class="featured-destination">
                <h2>Featured Destination</h2>
                <div class="video-thumbnail">
                    <video class="thumbnail-video" muted loop preload="metadata">
                        <source src="assets/yosemite.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <h3 style="margin: 10px 0;"><a href="LearnMoreAbt/Yosemite.html" class="link">Yosemite National Park</h3></a>
                <p style="line-height: 1.6;">Experience the majestic beauty of Yosemite's granite cliffs, waterfalls, and diverse wildlife. Our guided tours provide unforgettable adventures for all skill levels.</p>
            </div>

            <!-- User Schedules Section -->
            <div class="user-schedules-section">
                <h2>Your Upcoming Trip Schedules</h2>
                <?php if (!empty($upcoming_schedules)): ?>
                    <div class="schedules-grid">
                        <?php foreach ($upcoming_schedules as $schedule): ?>
                            <div class="schedule-card">
                                <div class="schedule-header">
                                    <h3><?php echo htmlspecialchars($schedule['destination_city']); ?>, <?php echo htmlspecialchars($schedule['destination_country']); ?></h3>
                                    <div class="schedule-date">
                                        <?php 
                                        $date = new DateTime($schedule['trip_date']);
                                        echo $date->format('M j, Y');
                                        if (!empty($schedule['trip_time'])) {
                                            $time = new DateTime($schedule['trip_time']);
                                            echo ' at ' . $time->format('g:i A');
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="schedule-content">
                                    <?php if (!empty($schedule['activities'])): ?>
                                        <div class="schedule-activities">
                                            <strong>Activities:</strong>
                                            <div class="activity-tags">
                                                <?php 
                                                $activities = explode(',', $schedule['activities']);
                                                foreach ($activities as $activity) {
                                                    $activity = trim($activity);
                                                    if (!empty($activity)) {
                                                        echo '<span class="activity-tag">' . htmlspecialchars($activity) . '</span>';
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($schedule['notes'])): ?>
                                        <div class="schedule-notes">
                                            <strong>Notes:</strong>
                                            <p><?php echo htmlspecialchars($schedule['notes']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="view-all-schedules">
                        <a href="ViewSchedules.php" class="view-all-button">VIEW ALL SCHEDULES</a>
                    </div>
                <?php else: ?>
                    <div class="no-schedules">
                        <p>You don't have any upcoming trip schedules yet.</p>
                        <a href="TripPlanner.php" class="nav-button" style="display: inline-block; margin-top: 10px;">CREATE YOUR FIRST TRIP</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <h2 class="section-title" style="margin-top: 40px; font-size: 22px;">Learn More About</h2>
            <div class="video-grid">
                <div class="video-card">
                    <div class="video-card-thumbnail">
                        <video class="card-video" muted loop preload="metadata">
                            <source src="assets/yosemite.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="video-card-content">
                        <h3><a href="LearnMoreAbt/Yosemite.html" class="link"> Yosemite National Park</a></h3>
                        <p>Discover the current featured destination! Breathtaking landscapes and natural wonders of one of America's most iconic national parks.</p>
                    </div>
                </div>
                
                <div class="video-card">
                    <div class="video-card-thumbnail">
                        <video class="card-video" muted loop preload="metadata">
                            <source src="assets/flyFishing.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="video-card-content">
                        <h3><a href="LearnMoreAbt/RockyMountain.html" class="link">Fly Fishing in the Rocky Mountains</a></h3>
                        <p>You'll get a seasoned guide and lots of dehydrated ravioli.</p>
                    </div>
                </div>

                <div class="video-card">
                    <div class="video-card-thumbnail">
                        <video class="card-video" muted loop preload="metadata">
                            <source src="assets/kayak.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="video-card-content">
                        <h3><a href="LearnMoreAbt/PugetSound.html" class="link">Puget Sound Kayaking</a></h3>
                        <p>One week of Ocean Kayaking in the Puget Sound.</p>
                    </div>
                </div>
                
                <div class="video-card">
                    <div class="video-card-thumbnail">
                        <video class="card-video" muted loop preload="metadata">
                            <source src="assets/scuba.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    <div class="video-card-content">
                        <h3>Level 5 Rapids!</h3>
                        <p>Put your helmet on and grab your wetsuit. It's time to conquer Siberia.</p>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    function setupVideoThumbnails(videoElement) {
                        videoElement.parentElement.classList.add('video-loading');

                        videoElement.addEventListener('loadedmetadata', function() {

                            videoElement.parentElement.classList.remove('video-loading');
                            videoElement.currentTime = 0.1;
                        });
                        videoElement.addEventListener('seeked', function() {
                            videoElement.pause();
                        });
                    }
                    
                    // featured video
                    const videoThumbnail = document.querySelector('.video-thumbnail');
                    const video = document.querySelector('.thumbnail-video');
                    setupVideoThumbnails(video);
                    
                    videoThumbnail.addEventListener('mouseenter', function() {
                        video.play();
                    });
                    
                    videoThumbnail.addEventListener('mouseleave', function() {
                        video.pause();
                    });
                    
                    // grid videos
                    const videoCards = document.querySelectorAll('.video-card-thumbnail');
                    videoCards.forEach(card => {
                        const cardVideo = card.querySelector('.card-video');
                        setupVideoThumbnails(cardVideo);
                        
                        card.addEventListener('mouseenter', function() {
                            cardVideo.play();
                        });
                        
                        card.addEventListener('mouseleave', function() {
                            cardVideo.pause();
                        });
                    });
                });
            </script>
        </div>
    </div>
</body>
</html>
