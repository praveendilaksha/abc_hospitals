<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<section id="home">
   
    <div class="container" style="margin-bottom: 180px;">
      <div class="row">
      <div class="welcome-container col-12 col-lg-6 mb-4">
        <div class="welcome-text">

            <div class="display-2 title" style="color: #03A6A6; font-weight: bold; text-shadow: 2px 2px 4px rgba(205, 255, 204, 0.5);">
              Welcome to <br> <b> ABC </b> Hospital <br><div class="display-4">Established in <b>1959</b> </div>
            </div>
            <p class="welcome-paragraph mt-5"">
              ABC Hospital has been a beacon of healthcare excellence since its inception in 1959.
              With a commitment to providing comprehensive and compassionate care,
              we have grown into a leading medical institution known for our state-of-the-art
              facilities and dedicated healthcare professionals.
            </p>
            <div class=" btn-contact-us btn btn-lg mt-3" 
                style="border: 2px solid #03A6A6; color: #03A6A6;" onmouseover="this.style.backgroundColor='#03A6A6'; this.style.color='white';" onmouseout="this.style.backgroundColor=''; this.style.color='#03A6A6';">
              Contact Us
            </div>
          </div>
        </div>
        <div class="slideshow col col-lg-6 mb-5 " >
          <div id="carouselExampleIndicators" class="carousel slide " data-bs-ride="carousel">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="images/hospital1.jpg" class="d-block w-100 " alt="Hospital Image 1">
              </div>
              <div class="carousel-item">
                <img src="images/hospital3.jpeg" class="d-block w-100 " alt="Hospital Image 3">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
              data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
              data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

</body>
</html>