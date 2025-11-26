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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compass - Destinations</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/compass.jpg" type="image/jpeg">
    <style>    
        body, html {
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
            /* Hide scrollbar for Chrome, Safari and Opera */
            &::-webkit-scrollbar {
                display: none;
            }
            
            /* Hide scrollbar  */
            -ms-overflow-style: none;  
            scrollbar-width: none;
        }
        
        .container {
            min-height: 100vh;
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }
        
        .content-section {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px;
            overflow-y: auto;
            position: relative;
            display: flex;
            flex-direction: column;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);

            /* Hide scrollbar for Chrome, Safari and Opera */
            &::-webkit-scrollbar {
                display: none;
            }
            
            /* Hide scrollbar  */
            -ms-overflow-style: none;  
            scrollbar-width: none;
        }
        
        .header-section {
            padding: 15px;
            margin: 0 0 30px 0;
            background-color: #000000;
            color: #FFFFFF;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            border-radius: 4px 4px 0 0;
            box-sizing: border-box;
        }        .compass-link {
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
        
        /* Update dropdown styles with smooth animation and delay */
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
            margin-top: 0;
        }
        
        .welcome-content h3 {
            color: #333333;
            font-weight: 500;
            margin-bottom: 0;
        }

        /* Card Grid Styling */
        .card-container {
            padding: 20px 0;
        }
        
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .card {
            background-color: rgba(255, 204, 102, 0.15);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-bottom: 3px solid #993300;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .card-image {
            height: 180px;
            overflow: hidden;
        }
        
        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .card-content {
            padding: 15px;
        }
        
        .card-description {
            margin: 15px 0;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .card-tags {
            margin: 15px 0;
        }
        
        .card-tag {
            background-color: rgba(255, 204, 102, 0.2);
            color: #993300;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 4px;
        }
        
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }
        
        .card-price {
            font-size: 18px;
            font-weight: 700;
            color: #993300;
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
            
            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<script>
    function MM_preloadImages() { //v3.0
        var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
        var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
        if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
    }

    function MM_swapImgRestore() { //v3.0
        var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
    }

    function MM_findObj(n, d) { //v4.0
        var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
        d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
        if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
        for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
        if(!x && document.getElementById) x=document.getElementById(n); return x;
    }

    function MM_swapImage() { //v3.0
        var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
        if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
    }
</script>
<body onLoad="MM_preloadImages('Assets/images/MenuTripPlanner_on.gif','Assets/images/MenuDestinations_on.gif','Assets/images/MenuTravelLogs_on.gif','Assets/images/MoreDetails_on.gif')">
    <div class="container">
        <div class="content-section">            <div class="header-section">
                <h2 style="margin: 0; padding: 0; color: #993300;">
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
                <h1 style="font-weight: 500; font-size: 36px;">FEATURED DESTINATIONS <img src="assets/compass.jpg" alt="Compass Icon" style="width: 30px; height: 30px; vertical-align: middle;"></h1>
                <h3>
                    Compass works hard to bring you the best possible trips for your rugged lifestyle.<br> 
                    Here you'll find our latest travel packages suited for the adventure spirit.</h3>
    

            <div class="card-container">
                <div class="card-grid">
                    <!--Surfing-->
                    <div class="card">
                        <!-- Top image -->
                        <div class="card-image">
                            <img src="Assets/images/surfing.jpg" alt="Surfing">
                        </div>

                        <!-- Card Content -->
                        <div class="card-content">
                            <img class="card-title" src="Assets/images/icon_surfer.gif" width="33" height="31" alt="Surfer Icon">

                            <p class="card-description">
                                Be ready to go on a moment's notice. We will call you when the surf is pumping and fly you out for five mornings of hurricane inspired summertime swells.
                            </p>

                            <div class="card-tags">
                                <span class="card-tag">includes lodging, food and airfare</span>
                            </div>

                            <div class="card-footer">
                                <span class="card-price">$960</span>
                                <a class="card-button" href="MoreDetails/Detail_Surf.htm"
                                onMouseOut="MM_swapImgRestore()"
                                onMouseOver="MM_swapImage('Image4','','Assets/images/MoreDetails_on.gif',1)">
                                    <img src="Assets/images/MoreDetails.gif" name="Image4" alt="More Details">
                                </a>
                            </div>
                        </div>
                    </div>

                    <!--Mountain Biking-->
                    <div class="card">
                        <!-- Top image -->
                        <div class="card-image">
                            <img src="Assets/images/mountains.jpg" alt="mountains">
                        </div>

                        <!-- Card Content -->
                        <div class="card-content">
                            <img class="card-title" src="Assets/images/iconbike.gif" width="32" height="32">

                            <p class="card-description">
                                Beautiful scenery combined with steep inclines and fast roads allowed for some great cycling. Don't forget the helmet!!
                            </p>

                            <div class="card-tags">
                                <span class="card-tag">includes lodging, food and airfare</span>
                            </div>

                            <div class="card-footer">
                                <span class="card-price">$1490</span>
                                <a href="MoreDetails/mtnBike.html" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image5','','Assets/images/MoreDetails_on.gif',1)">
                                    <img src="Assets/images/MoreDetails.gif" name="Image5" alt="More Details">
                                </a>
                            </div>
                        </div>
                    </div>

                    <!--Rock Climbing-->
                    <div class="card">
                        <!-- Top image -->
                        <div class="card-image">
                            <img src="Assets/images/climber.jpg" alt="mountains">
                        </div>

                        <!-- Card Content -->
                        <div class="card-content">
                            <img class="card-title" src="Assets/images/iconclimb.gif" width="32" height="32">

                            <p class="card-description">
                               In this three day trip you'll scale the majestic cliffs of beautiful Devil's Tower, Wyoming
                            </p>

                            <div class="card-tags">
                                <span class="card-tag">includes lodging, food and airfare</span>
                            </div>

                            <div class="card-footer">
                                <span class="card-price">$740</span>
                                <a href="MoreDetails/rockClimb.htm" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image6','','Assets/images/MoreDetails_on.gif',1)">
                                    <img src="Assets/images/MoreDetails.gif" name="Image6">
                                </a>
                            </div>
                        </div>
                    </div>
                </div> <!--card-grid-->
            </div><!--card-container-->
        </div><!--content-section-->
    </div><!--container-->
</body>
</html>
