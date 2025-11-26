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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $city      = $_POST['city'] ?? '';
    $country   = $_POST['country'] ?? '';
    $activity  = isset($_POST['activity']) ? implode(", ", $_POST['activity']) : '';
    $information = isset($_POST['info']) ? implode(", ", $_POST['info']) : '';
    $trip_date = $_POST['trip_date'] ?? '';
    $trip_time = $_POST['trip_time'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    // Get user information from session
    $session_username = $_SESSION['username'];
    
    // Get user_id from accounts table
    $user_stmt = $conn->prepare("SELECT id FROM accounts WHERE username = ?");
    $user_stmt->bind_param("s", $session_username);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    
    if ($user_result->num_rows > 0) {
        $user_row = $user_result->fetch_assoc();
        $user_id = $user_row['id'];
        
        // Insert trip schedule data
        $stmt = $conn->prepare("INSERT INTO trip_schedules (user_id, username, destination_country, destination_city, activities, information_needed, trip_date, trip_time, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssss", $user_id, $session_username, $country, $city, $activity, $information, $trip_date, $trip_time, $notes);

        if ($stmt->execute()) {
            $successMessage = "Trip schedule created successfully! Your adventure to $city, $country is planned for $trip_date at $trip_time.";
        } else {
            $successMessage = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $successMessage = "Error: User not found.";
    }
    
    $user_stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Compass - Trip Planner</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" href="assets/compass.jpg" type="image/jpeg">
  <style>    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      width: 100%;
      font-family: 'Montserrat', sans-serif;
      color: #333333;
      background-image: url('Assets/images/loginbg.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
    }
    
    .container {
      min-height: 100vh;
      width: 100%;
      padding: 20px;
      box-sizing: border-box;
    }
    
    .content-section {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
      overflow-y: auto;
      position: relative;
      display: flex;
      flex-direction: column;
      background-color: rgba(255, 255, 255, 0.8);
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);

      &::-webkit-scrollbar {
          display: none;
      }

      -ms-overflow-style: none;  
      scrollbar-width: none;
    }
      .header-section {      padding: 15px;
      margin: 0 0 30px 0;
      background-color: #000000;
      color: #FFFFFF;
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      border-radius: 4px 4px 0 0;
      box-sizing: border-box;
    }
      .compass-link {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
      text-decoration: none;
      color: inherit;
      margin: 0;
      padding: 0;
      display: inline-block;
      position: relative;
    }
    
    .compass-link:hover {
      color: #FFCC66;
    }
    
    /* Dropdown styles */
    .dropdown-container {
      position: relative;
      display: inline-block;
    }
    
    .dropdown-menu {
      display: block;
      position: absolute;
      background-color: #000000;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1000;
      border-radius: 0 0 4px 4px;
      top: 100%;
      left: 0;
      margin-top: 5px;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0s linear 0.5s; /* Increased delay */
      transform: translateY(-10px);
      pointer-events: none;
    }
    
    .dropdown-container:hover .dropdown-menu {
      opacity: 1;
      visibility: visible;
      transition: opacity 0.3s ease, transform 0.3s ease, visibility 0s;
      transform: translateY(0);
      pointer-events: auto;
    }
    
    /* Added padding below the trigger to create a hover-friendly gap */
    .dropdown-container::after {
      content: '';
      position: absolute;
      height: 10px;
      width: 100%;
      bottom: -10px;
      left: 0;
    }
    
    .dropdown-container:not(:hover) .dropdown-menu {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.5s ease, visibility 0s linear 0.5s, transform 0.3s ease; /* Slower transition */
      transform: translateY(-10px);
    }
    
    .dropdown-menu a {
      color: white;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
      font-family: 'Montserrat', sans-serif;
      font-weight: 500;
      font-size: 14px;
      transition: all 0.3s ease;
    }
    
    .dropdown-menu a:hover {
      background-color: #333;
      color: #FFCC66;
    }
    
    .logout-button {
      background-color: transparent;
      color: #fff;
      padding: 5px 15px;
      border-radius: 4px;
      cursor: pointer;
      font-family: 'Montserrat', sans-serif;
      font-weight: 500;
      transition: all 0.3s ease;
      text-decoration: none;
      font-size: 14px;
    }
    
    .logout-button:hover {
      color: #FFCC66;
    }
    
    .welcome-content {
      margin-top: 20px;
      padding: 20px;
      background-color: rgba(255, 204, 102, 0.15);
      border-radius: 5px;
    }
    
    .welcome-content h1 {
      color: #993300;
    }
    
    .welcome-content h3 {
      color: #333333;
    }
      .section {
      background-color: rgba(255, 204, 102, 0.25);
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 5px;
      border-left: 3px solid #993300;
    }
    
    h2 {
      color: #993300;
      margin-top: 0;
      font-weight: 600;
    }
    
    label {
      display: block;
      margin-top: 1rem;
      font-weight: 500;
      color: #333333;
    }
      input[type="text"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-family: 'Montserrat', sans-serif;
      font-size: 16px;
      box-sizing: border-box;
    }
    
    input[type="text"]:focus {
      outline: none;
      border-color: #FFCC66;
      box-shadow: 0 0 0 2px rgba(255, 204, 102, 0.25);
    }
    
    select, input[type="date"], input[type="time"], textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-family: 'Montserrat', sans-serif;
      font-size: 16px;
      box-sizing: border-box;
      margin-top: 0.5rem;
    }
    
    select:focus, input[type="date"]:focus, input[type="time"]:focus, textarea:focus {
      outline: none;
      border-color: #FFCC66;
      box-shadow: 0 0 0 2px rgba(255, 204, 102, 0.25);
    }
    
    textarea {
      resize: vertical;
      min-height: 100px;
    }
    
    .checkbox-group {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 1rem;
    }
    
    .checkbox-group label {
      font-weight: normal;
    }
    
    .map {
      text-align: center;
      margin-bottom: 20px;
    }
    
    .map img {
      max-width: 100%;
      height: auto;
      border-radius: 5px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    button {
      padding: 15px 20px;
      background-color: #333333;
      border: none;
      color: #FFFFFF;
      font-family: 'Montserrat', sans-serif;
      font-weight: 600;
      font-size: 16px;
      letter-spacing: 1px;
      cursor: pointer;
      transition: all 0.3s ease;
      border-radius: 3px;
      width: 100%;
      margin-top: 10px;
    }
    
    button:hover {
      background-color: #FFCC66;
      color: #000000;
    }
      a {
      text-decoration: none;
      color: white;
    }
    
    /* Additional styles to ensure dropdown works */
    .dropdown-menu a {
      color: white !important;
      display: block !important;
    }
      @media (max-width: 768px) {
      .container {
        padding: 10px;
      }
      
      .content-section {
        padding: 10px;
      }
    }
  </style>
</head>

<body>  
  <div class="container">
    <div class="content-section">        <div class="header-section">
        <h2 style="margin: 0; padding: 0; font-size: 24px">
          <div class="dropdown-container">
            <a href="CompassHome.php" class="compass-link">COMPASS</a>
            <div class="dropdown-menu">
              <a href="Destinations.php">DESTINATIONS</a>
              <a href="TripPlanner.php">TRIP PLANNER</a>
              <a href="TravelLog.php">TRAVEL LOG</a>
            </div>
          </div>
        </h2>
        <a href="Logout.php" class="logout-button">LOGOUT</a>      
      </div>
      
      <div class="welcome-content">
        <h1 style="font-weight: 500; font-size: 36px;">TRIP PLANNER <img src="assets/compass.jpg" alt="Compass Icon" style="width: 30px; height: 30px; vertical-align: middle;"></h1>
        <h3 style="font-weight: 500;">Plan your next adventure with our interactive trip planner.</h3>
      </div>
      
      <div class="map">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/80/World_map_-_low_resolution.svg/1280px-World_map_-_low_resolution.svg.png" 
          alt="World Map" />
        <p><em>Select a country and city below:</em></p>
      </div>

    <form action="" method="post">
      <div class="section">
        <h2>1. Destination</h2>
        <label for="country">Country:</label>
        <select id="country" name="country" required>
          <option value="">Select a country</option>
          <!-- Countries will be populated by JavaScript -->
        </select>

        <label for="city">City:</label>
        <select id="city" name="city" required>
          <option value="">Select a country first</option>
          <!-- Cities will be dynamically populated based on country selection -->
        </select>
      </div>

      <div class="section">
        <h2>2. Activity</h2>
        <p>Tell us what kinds of things you will be doing there:</p>
        <div class="checkbox-group">
          <label><input type="checkbox" name="activity[]" value="Hiking"> Hiking</label>
          <label><input type="checkbox" name="activity[]" value="Kayaking"> Kayaking</label>
          <label><input type="checkbox" name="activity[]" value="Fishing"> Fishing</label>
          <label><input type="checkbox" name="activity[]" value="Mountain Biking"> Mountain Biking</label>
          <label><input type="checkbox" name="activity[]" value="Skiing"> Skiing</label>
          <label><input type="checkbox" name="activity[]" value="Surfing"> Surfing</label>
        </div>
      </div>      <div class="section">
        <h2>3. Information</h2>
        <p>What kind of information do you want about this trip?</p>
        <div class="checkbox-group">
          <label><input type="checkbox" name="info[]" value="Transportation"> Transportation</label>
          <label><input type="checkbox" name="info[]" value="Weather"> Weather</label>
          <label><input type="checkbox" name="info[]" value="Political Info"> Political Info</label>
          <label><input type="checkbox" name="info[]" value="Health"> Health</label>
          <label><input type="checkbox" name="info[]" value="Gear"> Gear</label>
          <label><input type="checkbox" name="info[]" value="Activity Specific"> Activity Specific</label>
        </div>
      </div>

      <div class="section">
        <h2>4. Schedule</h2>
        <p>When are you planning this trip?</p>
        
        <label for="trip_date">Trip Date:</label>
        <input type="date" id="trip_date" name="trip_date" required min="<?= date('Y-m-d') ?>">
        
        <label for="trip_time">Trip Time:</label>
        <input type="time" id="trip_time" name="trip_time" required>
        
        <label for="notes">Additional Notes (Optional):</label>
        <textarea id="notes" name="notes" rows="4" placeholder="Any additional details about your trip..."></textarea>
      </div>      <div class="section">
        <h2>5. Submit Your Trip Schedule</h2>
        <button type="submit" class="nav-button" style="width: 100%">CREATE TRIP SCHEDULE</button>

        <?php if (!empty($successMessage)): ?>
        <div style="margin-top: 20px; padding: 15px; background-color: rgba(255, 204, 102, 0.6); border-left: 3px solid #993300; border-radius: 5px;">
            <p style="margin: 0; font-weight: bold; color: #993300;">
                <?= htmlspecialchars($successMessage) ?>
            </p>            <div style="margin-top: 15px;">
                <a href="ViewSchedules.php" class="nav-button" style="display: inline-block; text-decoration: none; margin-right: 10px;">VIEW MY SCHEDULES</a>
                <a href="TripPlanner.php" class="nav-button" style="display: inline-block; text-decoration: none;">CREATE ANOTHER</a>
            </div>
        </div>
        <?php endif; ?>
      </div>
    </form>
        </div><!--content-section-->
    </div><!--container-->

<script>
// Country-city data
const countryCityData = {
    "United States": ["New York", "Los Angeles", "Chicago", "Houston", "Phoenix", "Philadelphia", "San Antonio", "San Diego", "Dallas", "San Jose"],
    "United Kingdom": ["London", "Birmingham", "Manchester", "Glasgow", "Liverpool", "Bristol", "Edinburgh", "Sheffield", "Leeds", "Newcastle"],
    "Canada": ["Toronto", "Montreal", "Vancouver", "Calgary", "Edmonton", "Ottawa", "Winnipeg", "Quebec City", "Hamilton", "Halifax"],
    "Australia": ["Sydney", "Melbourne", "Brisbane", "Perth", "Adelaide", "Gold Coast", "Canberra", "Newcastle", "Wollongong", "Hobart"],
    "Germany": ["Berlin", "Hamburg", "Munich", "Cologne", "Frankfurt", "Stuttgart", "Düsseldorf", "Leipzig", "Dortmund", "Essen"],
    "France": ["Paris", "Marseille", "Lyon", "Toulouse", "Nice", "Nantes", "Strasbourg", "Montpellier", "Bordeaux", "Lille"],
    "Japan": ["Tokyo", "Yokohama", "Osaka", "Nagoya", "Sapporo", "Kobe", "Kyoto", "Fukuoka", "Kawasaki", "Hiroshima"],
    "China": ["Shanghai", "Beijing", "Guangzhou", "Shenzhen", "Tianjin", "Chongqing", "Wuhan", "Dongguan", "Chengdu", "Nanjing"],
    "Brazil": ["São Paulo", "Rio de Janeiro", "Brasília", "Salvador", "Fortaleza", "Belo Horizonte", "Manaus", "Curitiba", "Recife", "Porto Alegre"],
    "India": ["Mumbai", "Delhi", "Bangalore", "Hyderabad", "Chennai", "Kolkata", "Ahmedabad", "Pune", "Jaipur", "Lucknow"],
    "Russia": ["Moscow", "Saint Petersburg", "Novosibirsk", "Yekaterinburg", "Kazan", "Nizhny Novgorod", "Chelyabinsk", "Samara", "Omsk", "Rostov-on-Don"],
    "South Africa": ["Johannesburg", "Cape Town", "Durban", "Pretoria", "Port Elizabeth", "Bloemfontein", "Nelspruit", "Kimberley", "Polokwane", "Pietermaritzburg"],
    "Mexico": ["Mexico City", "Guadalajara", "Monterrey", "Puebla", "Tijuana", "León", "Juárez", "Cancún", "Acapulco", "Mérida"],
    "Italy": ["Rome", "Milan", "Naples", "Turin", "Palermo", "Genoa", "Bologna", "Florence", "Bari", "Catania"],
    "Spain": ["Madrid", "Barcelona", "Valencia", "Seville", "Zaragoza", "Málaga", "Murcia", "Palma", "Las Palmas", "Bilbao"],
    "South Korea": ["Seoul", "Busan", "Incheon", "Daegu", "Daejeon", "Gwangju", "Suwon", "Ulsan", "Changwon", "Seongnam"],
    "Argentina": ["Buenos Aires", "Córdoba", "Rosario", "Mendoza", "San Miguel de Tucumán", "La Plata", "Mar del Plata", "Salta", "Santa Fe", "San Juan"],
    "Egypt": ["Cairo", "Alexandria", "Giza", "Shubra El-Kheima", "Port Said", "Suez", "Luxor", "Aswan", "Mansoura", "Tanta"],
    "Turkey": ["Istanbul", "Ankara", "Izmir", "Bursa", "Adana", "Gaziantep", "Konya", "Antalya", "Mersin", "Diyarbakır"],
    "Thailand": ["Bangkok", "Nonthaburi", "Nakhon Ratchasima", "Chiang Mai", "Hat Yai", "Udon Thani", "Pak Kret", "Songkhla", "Pattaya", "Phuket"],
    "Ukraine": ["Kyiv", "Kharkiv", "Odesa", "Dnipro", "Donetsk", "Zaporizhzhia", "Lviv", "Kryvyi Rih", "Mykolaiv", "Mariupol"],
    "Poland": ["Warsaw", "Kraków", "Łódź", "Wrocław", "Poznań", "Gdańsk", "Szczecin", "Bydgoszcz", "Lublin", "Katowice"],
    "Netherlands": ["Amsterdam", "Rotterdam", "The Hague", "Utrecht", "Eindhoven", "Tilburg", "Groningen", "Almere", "Breda", "Nijmegen"],
    "Saudi Arabia": ["Riyadh", "Jeddah", "Mecca", "Medina", "Dammam", "Khobar", "Tabuk", "Buraydah", "Abha", "Khamis Mushait"],
    "Malaysia": ["Kuala Lumpur", "George Town", "Ipoh", "Shah Alam", "Johor Bahru", "Kota Kinabalu", "Kuching", "Petaling Jaya", "Malacca City", "Alor Setar"],
    "Iraq": ["Baghdad", "Basra", "Mosul", "Erbil", "Najaf", "Karbala", "Kirkuk", "Sulaymaniyah", "Nasiriyah", "Diwaniyah"],
    "Colombia": ["Bogotá", "Medellín", "Cali", "Barranquilla", "Cartagena", "Cúcuta", "Bucaramanga", "Pereira", "Santa Marta", "Ibagué"],
    "Chile": ["Santiago", "Valparaíso", "Concepción", "La Serena", "Antofagasta", "Temuco", "Rancagua", "Iquique", "Talca", "Arica"],
    "Peru": ["Lima", "Arequipa", "Trujillo", "Chiclayo", "Piura", "Cusco", "Iquitos", "Huancayo", "Tacna", "Pucallpa"],
    "Greece": ["Athens", "Thessaloniki", "Patras", "Heraklion", "Larissa", "Volos", "Rhodes", "Ioannina", "Chania", "Agrinio"],
    "Sweden": ["Stockholm", "Gothenburg", "Malmö", "Uppsala", "Västerås", "Örebro", "Linköping", "Helsingborg", "Jönköping", "Norrköping"],
    "Norway": ["Oslo", "Bergen", "Stavanger", "Trondheim", "Drammen", "Fredrikstad", "Kristiansand", "Sandnes", "Tromsø", "Skien"],
    "Finland": ["Helsinki", "Espoo", "Tampere", "Vantaa", "Oulu", "Turku", "Jyväskylä", "Lahti", "Kuopio", "Pori"],
    "Denmark": ["Copenhagen", "Aarhus", "Odense", "Aalborg", "Esbjerg", "Randers", "Kolding", "Horsens", "Vejle", "Roskilde"],
    "Portugal": ["Lisbon", "Porto", "Amadora", "Braga", "Coimbra", "Funchal", "Setúbal", "Queluz", "Cacém", "Vila Nova de Gaia"],
    "Indonesia": ["Jakarta", "Surabaya", "Bandung", "Medan", "Semarang", "Makassar", "Palembang", "Batam", "Pekanbaru", "Denpasar"],
    "Pakistan": ["Karachi", "Lahore", "Faisalabad", "Rawalpindi", "Multan", "Peshawar", "Islamabad", "Quetta", "Gujranwala", "Sialkot"],
    "Nigeria": ["Lagos", "Kano", "Ibadan", "Abuja", "Port Harcourt", "Benin City", "Maiduguri", "Zaria", "Aba", "Jos"],
    "Bangladesh": ["Dhaka", "Chittagong", "Khulna", "Rajshahi", "Sylhet", "Barisal", "Rangpur", "Comilla", "Narayanganj", "Mymensingh"],
    "Philippines": ["Quezon City", "Manila", "Davao City", "Caloocan", "Cebu City", "Zamboanga City", "Taguig", "Antipolo", "Pasig", "Cagayan de Oro"],
    "Vietnam": ["Ho Chi Minh City", "Hanoi", "Hai Phong", "Da Nang", "Can Tho", "Bien Hoa", "Nha Trang", "Hue", "Vung Tau", "Buon Ma Thuot"],
    "Iran": ["Tehran", "Mashhad", "Isfahan", "Karaj", "Shiraz", "Tabriz", "Qom", "Ahvaz", "Kermanshah", "Urmia"],
    "Democratic Republic of the Congo": ["Kinshasa", "Lubumbashi", "Mbuji-Mayi", "Kisangani", "Kananga", "Bukavu", "Goma", "Likasi", "Kolwezi", "Tshikapa"],
    "Germany": ["Berlin", "Hamburg", "Munich", "Cologne", "Frankfurt", "Stuttgart", "Düsseldorf", "Dortmund", "Essen", "Leipzig"],
    "France": ["Paris", "Marseille", "Lyon", "Toulouse", "Nice", "Nantes", "Strasbourg", "Montpellier", "Bordeaux", "Lille"]
};

// Populate country dropdown
document.addEventListener('DOMContentLoaded', function() {
    const countrySelect = document.getElementById('country');
    const citySelect = document.getElementById('city');
    
    // Sort countries alphabetically
    const countries = Object.keys(countryCityData).sort();
    
    // Populate countries dropdown
    countries.forEach(country => {
        const option = document.createElement('option');
        option.value = country;
        option.textContent = country;
        countrySelect.appendChild(option);
    });
    
    // Event listener for country change
    countrySelect.addEventListener('change', function() {
        // Clear current city options
        citySelect.innerHTML = '';
        
        const selectedCountry = this.value;
        
        if (selectedCountry) {
            // Add default option
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = 'Select a city';
            citySelect.appendChild(defaultOption);
            
            // Add cities for the selected country
            const cities = countryCityData[selectedCountry].sort();
            cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city;
                option.textContent = city;
                citySelect.appendChild(option);
            });
            
            citySelect.disabled = false;        } else {
            // If no country is selected
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'Select a country first';
            citySelect.appendChild(option);
            citySelect.disabled = true;
        }
    });
    
    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const tripDate = document.getElementById('trip_date').value;
        const tripTime = document.getElementById('trip_time').value;
        const country = document.getElementById('country').value;
        const city = document.getElementById('city').value;
        
        // Check if required fields are filled
        if (!country || !city || !tripDate || !tripTime) {
            e.preventDefault();
            alert('Please fill in all required fields (Destination, Date, and Time).');
            return false;
        }
        
        // Validate that trip date is not in the past
        const selectedDate = new Date(tripDate);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            e.preventDefault();
            alert('Trip date cannot be in the past. Please select a future date.');
            return false;
        }
        
        // Check if at least one activity is selected
        const activities = document.querySelectorAll('input[name="activity[]"]:checked');
        if (activities.length === 0) {
            const confirmNoActivity = confirm('No activities selected. Continue without selecting activities?');
            if (!confirmNoActivity) {
                e.preventDefault();
                return false;
            }
        }
        
        // Check if at least one information type is selected
        const infoTypes = document.querySelectorAll('input[name="info[]"]:checked');
        if (infoTypes.length === 0) {
            const confirmNoInfo = confirm('No information types selected. Continue without selecting information needs?');
            if (!confirmNoInfo) {
                e.preventDefault();
                return false;
            }
        }
    });
});
</script>

</body>
</html>

