<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Website</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet"
    href="https://cdn.jsdeliver.net/npm/boxicons@latest/css/boxicons.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
	  
    
</head>
<body>
<header>
<a href="../index.php" class="logo" ><h1>EV CHARGEMATE</h1></a>

<ul class="navbar">
    
 
<li><a href="../index.php">Home</a></li>
<li><a href="../about.php">About</a></li>
<li><a href="../services.php">Service</a></li>
<li><a href="../contact.php">Contact</a></li>
<li><div class="header-btn">
    <a href="../user/login/" class="sign-up"> Login</a>
    </div></li>
</ul><i class="material-icons" style="font-size:26px" id="showMenu">menu</i>

</header>
  
    <!--home-->
  <section class="home" id="home"> 
        <div class="text">
 

            </div> 
        </div>
        

    </section>
    <!--ride-->
    <section class="ride" id="ride">    
        <div class="heading">
            <span>How Its Work</span>
            <h1>Charge With 3 Easy Steps </h1>
        </div>
    <div class="ride-container">
        <div class="box">
           <i class="fa fa-map-marker" style="font-size:48px;color:red"></i>
            <h2>Choose A Location</h2>
             </div>

        <div class="box">
            <i class="fa fa-calendar" style="font-size:48px;color:red"></i>
            <h2>Pick-Up Date</h2>
              </div>

        <div class="box">
		  <i class="fa fa-check" style="font-size:48px;color:red"></i>
        
            <h2>Book A Slot</h2>
            </div>
    </div>
    </section>
    <!--Services-->
    <section class="Services" id="Services">
        <div class="heading">
            <span>Best Services</span>
            <h1>Explore Out Top Deals <br> From Top Rated Dealers</h1>
        </div>
        <div class="services-container">
            <div class="box">
                <div class="box-img">
                    <img src="img/AARGO Charging Station.png" alt="">
                </div>
                <h1>SR Charging Station</h1>
                <h3>Location: Ambawadi,L-colony,Ahemdabad </h3>
                <h3>Charging Timeing : 11:00am - 6:00pm </h3>
                
                <h3>Address: Swiss Plaza, F 1, Patel Colony, Opposite Manekbaug Hall, Ambawadi, L Colony-380015 </h3>
                
                <a href="../user/login" class="btn">Book A Slot</a>
            </div>

            <div class="box">
                <div class="box-img">
                    <img src="img/Yahhvi Charging Station.png" style="object-fit:cover;" alt="">
                </div>
                <h1>Tectonic Power Pvt ltd</h1>
                <h3>Location: Gota,Ahemdabad </h3>
                <h3>Charging Timeing : 9:00am - 7:00pm </h3>
                
                <h3>Address: Auda Garden, Shop No12, 1st Floor, Shripad Residency, 7, Gota, Near Vishvash City, Naroda Road, Gota-382481</h3>
                
                <a href="../user/login" class="btn">Book A Slot</a>
            </div>

            <div class="box">
                <div class="box-img">
                    <img src="img/Saraswat Motors .png" alt="">
                </div>
                <h1>Focal charge charging station </h1>
                <h3>Location: jagatpur,Ahemdabad </h3>
                <h3>Charging Timeing : 24 Hours </h3>
                
                <h3>Address: Ganesh Glory 11 Road, Sarkhej Gandhinagar Highway, Jagatpur-382470 </h3>
              
                <a href="../user/login" class="btn">Book A Slot</a>
            </div>

           
        </div>
    </section>
    <!--About-->
    <section class="about" id="about">
        <div class="heading">
            <span>About Us</span>
            <h1>Best Customer Experience</h1>
        </div>
        <div class="about-container">
            <div class="about-img">
                <img src="img/car-zone.png" alt="">
            </div>
            <div class="about-text">
                <span>About Us</span>
                <p> We provide charging stations for almost all types of electronic vehicles in India.

Charging Stations for electronic vehicles
Bicycle Rentals</p>
                <a href="#" class="btn">Learn More</a>
            </div>
        </div>
    </section>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
$(document).ready(function(){
 $('#showMenu').click(function () {
    if ($('.navbar').is(':hidden')) {
        $('.navbar').show();
    } else {
        $('.navbar').hide();
    }
  }); 
});
</script>
</body>
</html>
