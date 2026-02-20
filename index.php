<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <title> Hotel Moonlight </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@400;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="css/common.css">
    <style>
      
      .availability-form{
        margin-top: -50px;
        z-index: 2;
        position: relative;
      }

      @media screen and (max-width: 575px){
        .availability-form{
        margin-top: 25px;
        padding: 0 35px;

      }
      }
    </style>

</head>



<body class="bg-light">
  <?php require('inc/header.php'); ?>


  <!--SLIDING IMAGES-->

    <div class="container-fluid px-lg-4 mt-4">
      <div class="swiper swiper-container">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <img src="images/1.webp" class="w-100 d-block" />
          </div>
          <div class="swiper-slide">
            <img src="images/2.webp" class="w-100 d-block" />
          </div>
          <div class="swiper-slide">
            <img src="images/3.webp" class="w-100 d-block" />
          </div>
          <div class="swiper-slide">
            <img src="images/4.webp" class="w-100 d-block" />
          </div>
          <div class="swiper-slide">
            <img src="images/5.webp" class="w-100 d-block" />
          </div>

        </div>
        <!--
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
      </div>
      -->
    </div>
  <!--CHECK AVAILABILITY FORM-->
  <div class="container availability-form">
    <div class="row">
      <div class="col-lg-12 bg-white shadow p-4 rounded">
        <h5 class="mb-4">Check Booking Availability</h5>
        <form>
          <div class="row align-items-end">
             <div class="col-lg-3 mb-3">
              <label class="form-label" style="font-weight: 500;">Check-In</label>
              <input type="date" class="form-control shadow-none">
            </div>
            <div class="col-lg-3 mb-3">
              <label class="form-label" style="font-weight: 500;">Check-Out</label>
              <input type="date" class="form-control shadow-none">
            </div>
            <div class="col-lg-3 mb-3">
              <label class="form-label" style="font-weight: 500;">Adult</label>
              <select class="form-select form-select shadow-none">
                <option selected>Open this select menu</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
            </select>
            </div>
            <div class="col-lg-2 mb-3">
              <label class="form-label" style="font-weight: 500;">Children</label>
              <select class="form-select form-select shadow-none">
                <option selected>Open this select menu</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
            </select>
            </div>
            <div class="col-lg-1 mb-lg-3 mt-2">
              <button type="submit" class="btn text-white shadow-none custom-bg">Submit</button>
            </div>
          </div>  
        </form>
        
      </div>
 
    </div>
  </div>

<!--OUR ROOMS-->
  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR ROOMS</h2>
  <div class="container">
    <div class="row">

      <div class="col-lg-4 col-md-6 my-3">
        <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
          <img src="images/stand.jpg" class="card-img-top">
          <div class="card-body">
          <h5>Standard Room</h5>
          <h6 class="mv-4">NPR2000 per night</h6>
          <div class="feature mb-4">
            <h6 class="mb-1">Features</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 Queen Bed
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            City View
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Work Desk
            </span>
          
          </div>
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Free Wifi
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Television
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Attached Bathroom
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            24/7 Room Service
            </span>
          </div>
          <div class="rating mb-4">
            <h6 class="mb-1">Rating</h6>
            <span class="badge rounded-pill b-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>
          </div>
          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sn text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sn btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6 my-3">
        <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
          <img src="images/deluxee.webp" class="card-img-top">
          <div class="card-body">
          <h5>Deluxe Room</h5>
          <h6 class="mv-4">NPR4000 per night</h6>
          <div class="feature mb-4">
            <h6 class="mb-1">Features</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 King Bed 
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Balcony
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Seating Area
            </span>
          
          </div>
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Free Wifi
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Smart Television
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            AC
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Mini Fridge
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Hot/Cold Shower
            </span>
          </div>
          <div class="rating mb-4">
            <h6 class="mb-1">Rating</h6>
            <span class="badge rounded-pill b-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>
          </div>
          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sn text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sn btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 col-md-6 my-3">
        <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
          <img src="images/suitee.webp" class="card-img-top">
          <div class="card-body">
          <h5>Suite Room</h5>
          <h6 class="mv-4">NPR6000 per night</h6>
          <div class="feature mb-4">
            <h6 class="mb-1">Features</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Separate Living Room
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Luxury Interior
            </span>
    
          </div>
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Free Wifi
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Smart Television
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            AC
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Mini Bar
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Free Breakfast & Dinner
            </span>
          </div>
          <div class="rating mb-4">
            <h6 class="mb-1">Rating</h6>
            <span class="badge rounded-pill b-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>
          </div>
          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sn text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sn btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>


      <div class="col-lg-12 text-center mt-5">
        <a href="#" class="btn btn-sn btn-outline-dark rounded-0 fw-bold shadow-none"> More Rooms>>></a>
      </div>
    </div>
  </div>

<!--OUR FACILITIES-->
  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR FACILITIES</h2>
  <div class="container">
    <div class="row just justify-content-evenly px-lg-0 px-md-0 px-5 ">
      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/wifi.png" width="80px">
        <h5 class= "mt-1">Wifi</h5>
      </div>

      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
         <img src="images/service.jpg" width="110" height="140" >

        <h5 class= "mt-3"> 24/7 Room Service </h5>
      </div>

      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/ac.png" width="80" height="120" >
        <h5 class= "mt-1">AC</h5>
      </div>

      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/dinnerr.png" width="130" height="150" >
        <h5 class= "mt-1">Dinner</h5>
      </div>

      <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
        <img src="images/parking.png" width="130" height="150" >
        <h5 class= "mt-1">Parking</h5>
      </div>


    </div>
  </div>
  <div class="col-lg-12 text-center mt-5">
    <a href="#" class="btn btn-sn btn-outline-dark rounded-0 fw-bold shadow-none"> More Facilities>>></a>
  </div>

<!--Contact Us-->
  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Contact Us</h2>
  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-md-8 mb-3 bg-white rounded">
        <iframe class="w-100 rounded" height="320px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.013050725758!2d85.30621237409126!3d27.716883325073272!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19a9497379a9%3A0x9fc767a1a79b103b!2sHotel%20Moonlight!5e0!3m2!1sen!2snp!4v1771424217115!5m2!1sen!2snp"  loading="lazy"></iframe>
      </div>
      <div class="col-lg-4 col-md-4">
        <div class="bg-white p-4 rounded mb-4">
          <h5>Call Us</h5>
          <i class="bi bi-telephone-fill"></i>
          <a href="tel:075 52012398" class="d-inline-block mb-2 text-decoration-none text-dark">075 52012398</a>
          <br>
          <i class="bi bi-telephone-fill"></i>
          <a href="tel:075 52098123" class="d-inline-block mb-2 text-decoration-none text-dark">075 52098123</a>
        </div>
        

        <div class="bg-white p-4 rounded mb-4">
          <h5>Follow Us</h5>
          <i class="bi bi-twitter-x me-3 fs-4"></i>
          <i class="bi bi-instagram me-3 fs-4"></i>
          <i class="bi bi-tiktok me-3 fs-4"></i>
          <i class="bi bi-facebook me-3 fs-4"></i>
        </div>
      </div>
    </div>
  </div>

  <!--Footer-->
  <div class="container-fluid bg-white mt-5">
    <div class="row">
      <div class="col-lg-4 p-4">
        <h3 class="h-font fw-bold fs-3 mb-2">Hotel Moonlight</h3>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. 
          Velit ut perspiciatis blanditiis itaque quae nemo possimus
          atque laudantium. Pariatur dicta cum omnis ducimus ratione saepe. 
          Iusto odio vero laborum mollitia.</p>
      </div>
      <div class="col-lg-4 p-4">
        <h5 class="mb-3">Links</h5>
        <a href="#" class="d-inline-block mb-2 text-dark text-decoration-none">Home</a> <br>
        <a href="#" class="d-inline-block mb-2 text-dark text-decoration-none">Rooms</a> <br>
        <a href="#" class="d-inline-block mb-2 text-dark text-decoration-none">Facilities</a> <br>
        <a href="#" class="d-inline-block mb-2 text-dark text-decoration-none">Contact Us</a> <br>
        <a href="#" class="d-inline-block mb-2 text-dark text-decoration-none">About</a> <br>
      </div>
      <div class="col-lg-4 p-4">
        <h5 class="mb-3">Follow Us</h5>
        <a href="#" class="d-inline-block text-dark text-decoration-none mb-2">
          <i class="bi bi-twitter-x me-3 fs-4"></i>
        </a>
        <a href="#" class="d-inline-block text-dark text-decoration-none mb-2">
          <i class="bi bi-instagram me-3 fs-4"></i>
        </a>
        <a href="#" class="d-inline-block text-dark text-decoration-none mb-2">
          <i class="bi bi-tiktok me-3 fs-4"></i>
        </a>
        <a href="#" class="d-inline-block text-dark text-decoration-none">
          <i class="bi bi-facebook me-3 fs-4"></i>
        </a>
      </div>
    </div>
  </div> 
  <h6 class="text-center bg-dark text-white p-3 m-0">Designed and Developed By Hotel Moonlight</h6>   
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
