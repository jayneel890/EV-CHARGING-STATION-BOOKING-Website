<?php
session_start();
if (!isset($_SESSION['SESSION_EMAIL'])) {
    header("Location: index.php");
    die();
}

include 'config.php';

// Get current user
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='{$_SESSION['SESSION_EMAIL']}'");
$row = mysqli_fetch_assoc($query);

// Get station details
$stations = [];
$sql = "SELECT * FROM stationdetail";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($station = mysqli_fetch_assoc($result)) {
        $stations[] = $station;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>EV CHARGEMATE</title>
    <link href="css/style.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
    <style>
        #map {
            width: 100%;
            height: 400px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div id="main-wrapper">

    <!-- Header & Navigation -->
    <div class="nav-header">
        <a href="#" class="brand-logo">
            <p class="brand-title" style="font-size: 30px;">User</p>
        </a>
        <div class="nav-control">
            <div class="hamburger"><span class="line"></span><span class="line"></span><span class="line"></span></div>
        </div>
    </div>

    <div class="header">
        <div class="header-content">
            <nav class="navbar navbar-expand">
                <div class="collapse navbar-collapse justify-content-between">
                    <div class="header-left">
                        <div class="dashboard_bar">Charging Details</div>
                    </div>
                    <ul class="navbar-nav header-right">
                        <li class="nav-item">
                            <a href="login/logout.php" class="btn btn-primary">Logout</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <div class="dlabnav">
        <div class="dlabnav-scroll">
            <ul class="metismenu" id="menu">
                <li class="dropdown header-profile">
                    <a class="nav-link" href="javascript:void(0);">
                        <img src="images/ion/man (1).png" width="20" alt=""/>
                        <div class="header-info ms-3">
                            <span class="font-w600"><?php echo $row['name']; ?></span>
                        </div>
                    </a>
                </li>
                <li><a href="Dashboard.php"><i class="flaticon-025-dashboard"></i><span class="nav-text">Dashboard</span></a></li>
                <li><a href="charging-station.php"><i class="flaticon-050-info"></i><span class="nav-text">Charging Station</span></a></li>
                <li><a href="carbooking.php"><i class="flaticon-041-graph"></i><span class="nav-text">Rent Car</span></a></li>
                <li><a href="emergencyservices.php" aria-expanded="false">
    <i class="flaticon-381-warning"></i>
    <span class="nav-text">Emergency Services</span>
</a></li>
            </ul>
        </div>
    </div>

    <!-- Content -->
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <!-- Charging Table -->
                <div class="col-xl-6 col-xxl-12">
                    <div class="card">
                        <div class="card-header d-block d-sm-flex border-0">
                            <h4 class="card-title mb-2">Charging Details</h4>
                        </div>
                        <div class="card-body tab-content p-0">
                            <div class="table-responsive">
							<table class="table table-responsive-md card-table transactions-table">
											<tbody>
												<tr> 
													<td>
														<h6 class="fs-16 font-w600 mb-0"><a href="javascript:void(0);" class="text-black">ID</a></h6>
														 
													</td>
													<td>
														<h6 class="fs-16 text-black font-w600 mb-0">Station Name</h6>
														 
													</td><td>
														<h6 class="fs-16 text-black font-w600 mb-0">Mobile number</h6>
														 
													</td>
													<td>
														<h6 class="fs-16 text-black font-w600 mb-0">Address</h6>
														 
													</td>
													<td>
														<h6 class="fs-16 text-black font-w600 mb-0">Email</h6>
														 
													</td>
                                                    <td>
														<h6 class="fs-16 text-black font-w600 mb-0">Check for book</h6>
														 
													</td>
													 
													
													 
													 
												</tr>
												<?php  
									$sql="SELECT * FROM stationdetail";
									$result=mysqli_query($conn,$sql);
									$present=mysqli_num_rows($result);
									if($present>0)
									{

									while($row=mysqli_fetch_assoc($result))
									{
										?>
												<tr>
													 
													<td>
														<h6 class="fs-16 font-w600 mb-0"><a href="javascript:void(0);" class="text-black"><?php echo $row['id'];?></a></h6>
														 
													</td>
													<td>
														<h6 class="fs-16 text-black font-w600 mb-0"><?php echo $row['station-name'];?><h6>
														 
													</td>
													<td>
														<h6 class="fs-16 text-black font-w600 mb-0"><?php echo $row['mobile-number'];?><h6>
														 
													</td>
													<td>
														<h6 class="fs-16 text-black font-w600 mb-0"><?php echo $row['address'];?><h6>
														 
													</td>
													<td>
														<h6 class="fs-16 text-black font-w600 mb-0"><?php echo $row['email'];?><h6>
														 
													</td>
                                                   
                                                    <td>
												<a class='btn btn-primary btn-l' href="station1/index.php"<?php echo $row['book'];?>>Booking</a> 
                                                    </td>
													 
												
											
									</tr>
                                   								 
												 <?php }} ?>
                                    <td>
												<a class='btn btn-primary btn-l' href="station1/index.php">Booking</a> 
                                    </td>
											 
                                                </tbody>
										</table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leaflet Map -->
				<div class="col-xl-6 col-xxl-12">
    <div class="card">
        <div class="card-header d-block d-sm-flex border-0">
            <h4 class="card-title mb-2">Charging Station Map</h4>
        </div>
        <div class="card-body tab-content p-0">
            <div id="map" style="height: 500px; width: 100%; border-radius: 10px;"></div>
        </div>
    </div>
</div>

            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <!-- Leaflet JS and CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>


<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script>
    // Initialize the map and set its view to Gujarat
    var map = L.map('map').setView([22.9734, 72.6266], 7); // Centered on Gujarat

    // Add OpenStreetMap tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Define markers for 3 cities in Gujarat
    var stations = [
    // Ahmedabad Stations
    {
        name: "SR charging station",
        lat: 23.018733,
        lng: 72.544211,
        address: "ambawadi, ahemdabad"
    },
    {
        name: "Tecatonic power pvt Ltd.",
        lat: 23.097171,
        lng: 72.540024,
        address: "jagatpur,ahemdabad"
    },
    {
        name: "Focal charge chargong station",
        lat: 23.114358,
        lng: 72.540199,
        address: "jagatpur,ahemdabad"
    },
    {
        name: "Mobilane charging station",
        lat: 23.020260,
        lng: 72.650511,
        address: "GIDC,Odhav,Ahemdabad"
    },
    {
        name: "Torrent power charging station",
        lat: 23.044305,
        lng: 72.546972,
        address: "Memnagar,Ahemdabad"
    },
    {
        name: "BM Connect EV",
        lat: 23.029818,
        lng: 72.564523,
        address: "Ellisbridge,Ahemdabad"
    },
    {
        name: "AtherGrid charging station",
        lat: 23.094989,
        lng: 72.546408,
        address: "Gota,Ahemdabad"
    },
    {
        name: "Capital EV charging station",
        lat: 23.076909,
        lng: 72.589643,
        address: "sabarmati, Ahmedabad"
    },
    {
        name: "JIO BP Pluse",
        lat: 23.043956,
        lng: 72.588732,
        address: "Shahibaug, Ahmedabad"
    },
    {
        name: "TATA charging station",
        lat: 23.046270,
        lng: 72.530702,
        address: "Drive in road, Ahmedabad"
    },
    {
        name: "Taditenergy charging station",
        lat: 23.035952,
        lng: 72.479455,
        address: "Ambli, Ahmedabad"
    },
    {
        name: "Plug X",
        lat: 23.089246,
        lng: 72.541362,
        address: "Chandlodiya,ahemdabad"
    },
    {
        name: "Statiq charging station",
        lat: 23.210211,
        lng: 72.635847,
        address: "block a,sector-6,Gandhinagar"
    },
    {
        name:"GLIDA charging station",
        lat: 23.247505,
        lng:72.668556,
        address:"Sector-30,Ghandhinagar"
    }]
   
    // Loop through each station and add marker
    stations.forEach(station => {
        L.marker([station.lat, station.lng])
            .addTo(map)
            .bindPopup(`<strong>${station.name}</strong><br>${station.address}`);
    });
</script>


    <!-- JS Includes -->
    <script src="vendor/global/global.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/dlabnav-init.js"></script>
</div>
</body>
</html>
