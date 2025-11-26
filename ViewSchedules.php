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

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "useraccountsdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user's trip schedules
$session_username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT * FROM trip_schedules WHERE username = ? ORDER BY trip_date ASC, trip_time ASC");
$stmt->bind_param("s", $session_username);
$stmt->execute();
$result = $stmt->get_result();
$trip_schedules = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compass - My Trip Schedules</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-section h1 {
            color: #333;
            font-size: 28px;
            font-weight: 600;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .nav-button {
            padding: 12px 20px;
            background-color: #333333;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .nav-button:hover {
            background-color: #FFCC66;
            color: #000;
        }

        .schedules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .schedule-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .schedule-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .schedule-header {
            border-bottom: 2px solid #FFCC66;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .destination {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .schedule-datetime {
            color: #993300;
            font-weight: 600;
            font-size: 16px;
        }

        .schedule-details {
            margin-top: 15px;
        }

        .detail-section {
            margin-bottom: 12px;
        }

        .detail-label {
            font-weight: 600;
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .detail-content {
            color: #333;
            font-size: 14px;
            line-height: 1.5;
        }

        .activity-tags, .info-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 5px;
        }

        .tag {
            background-color: #f0f8ff;
            color: #333;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            border: 1px solid #ddd;
        }

        .notes {
            background-color: #f9f9f9;
            padding: 10px;
            border-radius: 4px;
            border-left: 3px solid #FFCC66;
            font-style: italic;
        }

        .no-schedules {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .no-schedules h3 {
            color: #666;
            margin-bottom: 15px;
        }

        .no-schedules p {
            color: #999;
            margin-bottom: 20px;
        }

        .date-status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }

        .upcoming {
            background-color: #d4edda;
            color: #155724;
        }

        .past {
            background-color: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .schedules-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h1>My Trip Schedules</h1>
            <div class="nav-buttons">
                <a href="TripPlanner.php" class="nav-button">NEW SCHEDULE</a>
                <a href="CompassHome.php" class="nav-button">HOME</a>
                <a href="Logout.php" class="nav-button">LOGOUT</a>
            </div>
        </div>

        <?php if (empty($trip_schedules)): ?>
            <div class="no-schedules">
                <h3>No Trip Schedules Yet</h3>
                <p>You haven't created any trip schedules yet. Start planning your next adventure!</p>
                <a href="TripPlanner.php" class="nav-button">CREATE YOUR FIRST SCHEDULE</a>
            </div>
        <?php else: ?>
            <div class="schedules-grid">
                <?php foreach ($trip_schedules as $schedule): ?>
                    <?php
                        $trip_date = new DateTime($schedule['trip_date']);
                        $today = new DateTime();
                        $is_upcoming = $trip_date >= $today;
                        $formatted_date = $trip_date->format('F j, Y');
                        $formatted_time = date('g:i A', strtotime($schedule['trip_time']));
                    ?>
                    <div class="schedule-card">
                        <div class="schedule-header">
                            <div class="destination">
                                <?= htmlspecialchars($schedule['destination_city']) ?>, <?= htmlspecialchars($schedule['destination_country']) ?>
                            </div>
                            <div class="schedule-datetime">
                                <?= $formatted_date ?> at <?= $formatted_time ?>
                                <span class="date-status <?= $is_upcoming ? 'upcoming' : 'past' ?>">
                                    <?= $is_upcoming ? 'Upcoming' : 'Past' ?>
                                </span>
                            </div>
                        </div>

                        <div class="schedule-details">
                            <?php if (!empty($schedule['activities'])): ?>
                                <div class="detail-section">
                                    <div class="detail-label">Planned Activities:</div>
                                    <div class="activity-tags">
                                        <?php 
                                        $activities = explode(', ', $schedule['activities']);
                                        foreach ($activities as $activity):
                                        ?>
                                            <span class="tag"><?= htmlspecialchars(trim($activity)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($schedule['information_needed'])): ?>
                                <div class="detail-section">
                                    <div class="detail-label">Information Needed:</div>
                                    <div class="info-tags">
                                        <?php 
                                        $info_types = explode(', ', $schedule['information_needed']);
                                        foreach ($info_types as $info):
                                        ?>
                                            <span class="tag"><?= htmlspecialchars(trim($info)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($schedule['notes'])): ?>
                                <div class="detail-section">
                                    <div class="detail-label">Notes:</div>
                                    <div class="notes">
                                        <?= nl2br(htmlspecialchars($schedule['notes'])) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="detail-section">
                                <div class="detail-label">Created:</div>
                                <div class="detail-content">
                                    <?= date('F j, Y g:i A', strtotime($schedule['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
