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
<nav class="navbar navbar-expand-lg navbar-light bg-white pz-lg-3 py-lg-2 shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand me-5 fw-bold fs-3 h-font " href="index.php">Hotel Moonlight</a>
    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link me-2" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="#">Rooms</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="#">Facilities</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="#">Contact Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link me-2" href="#">About</a>
        </li>
         
       
      </ul>
      <div class="d-flex">
        <button type="button" class="btn btn-outline-dark shadow-none me-lg-3 me-2" data-bs-toggle="modal" data-bs-target="#loginModel">
        Login 
        </button>
        <button type="button" class="btn btn-outline-dark shadow-none" data-bs-toggle="modal" data-bs-target="#registerModel">
        Register
        </button>
     </div>
    </div>
  </div>
</nav>

    <div class="modal fade" id="loginModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form>
                    <div class="modal-header">
                        <h5 class="modal-title d-flex align-items-centre">
                        <i class="bi bi-person-circle fs-3 me-2"></i>
                            User Login</h5>
                        <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                       
                        <div class="mb-4">
                            <label class="form-label">Email address</label>
                            <input type="email" class="form-control shadow-none">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control shadow-none">
                        </div>
                        <div class="d-flex align-items-centre justify-content-between mb-2">
                        <button type="submit" class="btn btn-dark shadow-none">Login</button>
                        <a href="javascript: void(0)" class="text-secondary text-decoration-none"> Forget Password</a>
                        </div>  
                    </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="registerModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form>
                    <div class="modal-header">
                        <h5 class="modal-title d-flex align-item-centre">
                            <i class="bi bi-person-lines-fill fs-3 me-2"></i>
                            User Registration</h5>
                        <button type="reset" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <span class="badge text-bg-light text-dark mb-3 text-wrap lh-base">
                        Note:Your details must match with you ID(Password, Driving License, Birth Certificate etc) that will required during check-in 
                      </span>
                      <div class="container-fluid">
                        <div class="row">
                          <div class="col-md-6 ps-0 mb-3">
                            <label class="form-label">Name</label>
                            <input type="name" class="form-control shadow-none">
                          </div>
                          <div class="col-md-6 p-0 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control shadow-none">
                          </div>
                          <div class="col-md-6 p-0 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="number" class="form-control shadow-none">
                          </div>
                          <div class="col-md-6 p-0 mb-3">
                            <label class="form-label">Picture</label>
                            <input type="file" class="form-control shadow-none">
                          </div>
                          <div class="col-md-12 p-0 mb-3">
                            <label class="form-label">Address</label>

                            <textarea class="form-control shadow-none" rows="1"></textarea>
                          </div>
                          <div class="col-md-6 p-0 mb-3">
                            <label class="form-label">Pin code</label>
                            <input type="number" class="form-control shadow-none">
                          </div>
                          <div class="col-md-6 p-0 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control shadow-none">
                          </div>
                          <div class="col-md-6 p-0 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control shadow-none">
                          </div>
                          <div class="col-md-6 p-0 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control shadow-none">
                          </div>
                          </div>
                          
                      </div>
                      
                      <div class="text-center my-1">
                        <button type="submit" class="btn btn-dark shadow-none">Register</button>

                      </div>
                        
                    </div>
                </form>      
            </div>
        </div>
    </div>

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
          <img src="images/6.jpg" class="card-img-top">
          <div class="card-body">
          <h5>Simple Room Name</h5>
          <h6 class="mv-4">NPR2000 per night</h6>
          <div class="feature mb-4">
            <h6 class="mb-1">Features</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            2 Rooms
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 Bathroom
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 Balcony
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            3 Sofa
            </span>
          </div>
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Wifi
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Television
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            AC
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Room Heater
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
          <img src="images/6.jpg" class="card-img-top">
          <div class="card-body">
          <h5>Simple Room Name</h5>
          <h6 class="mv-4">NPR2000 per night</h6>
          <div class="feature mb-4">
            <h6 class="mb-1">Features</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            2 Rooms
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 Bathroom
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 Balcony
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            3 Sofa
            </span>
          </div>
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Wifi
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Television
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            AC
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Room Heater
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
          <img src="images/6.jpg" class="card-img-top">
          <div class="card-body">
          <h5>Simple Room Name</h5>
          <h6 class="mv-4">NPR2000 per night</h6>
          <div class="feature mb-4">
            <h6 class="mb-1">Features</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            2 Rooms
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 Bathroom
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            1 Balcony
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            3 Sofa
            </span>
          </div>
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Wifi
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Television
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            AC
            </span>
            <span class="badge text-bg-light text-dark text-wrap lh-base">
            Room Heater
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
    <div class="row">
      <div class="col-lg-2 col-md-2:text-center bg-white rounded shadow py-4 my-3">
        <img src="images/wifi.png" width="80px">
        <h5 class= "mt-1">    Wifi</h5>
      </div>
    </div>
  </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
      var swiper = new Swiper(".swiper-container", {
        spaceBetween: 30,
        effect: "fade",
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        }
        /*
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        */
      
      });
    </script>

</body>
</html>
