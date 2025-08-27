<?php include("header.html")
?>
<body> 

  <div class="home">

    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">

      <div class="carousel-inner">
        
        <div class="carousel-item active">
          <img src="image/car.jpg" class="d-block w-100" alt="Image 1" height="400">
        </div>

        <div class="carousel-item">
          <img src="image/suv.jpeg" class="d-block w-100" alt="Image 2" height="400">
        </div>

      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>

      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>

    </div>

    <div class="heading">
      <h1 align="center">CARS</h1>
    </div>

    <div class="para">
      <p>
        A car is a four-wheeled vehicle designed primarily for transporting people on roads. It is powered by an internal combustion engine or, in modern times, an electric motor. Cars come in various shapes and sizes from compact hatchbacks to luxurious sedans, rugged SUVs to high-speed sports cars. They have become an essential part of daily life, offering convenience, speed, and comfort for personal and family transportation. With advancements in technology, many cars today feature smart systems like GPS navigation, automatic braking, and even semi-autonomous driving.

        Beyond functionality, cars have also become symbols of status, freedom, and innovation. Automotive design blends engineering with style, creating vehicles that are not only efficient but also visually appealing. With growing concern for the environment, the industry is rapidly shifting towards electric and hybrid vehicles, aiming to reduce carbon emissions. Whether for commuting, leisure travel, or exploration, the car remains a powerful tool that connects people and places with unmatched mobility.
      </p>
    </div>

    <div class="photos">
      <img src = "image/bmw.jpeg" height="300px" width="300px" />
      <img src = "image/ww.jpeg" height="300px" width="300px" />
      <img src = "image/mer.jpeg" height="300px" width="300px" />
    </div>

    <div class="container my-5">
      <div class="row g-4">
        
        <div class="col-md-3">
          <div class="card shadow">
            <img src="image/sup.jpeg" class="card-img-top" alt="Car Image">
            <div class="card-body">
              <h5 class="card-title">Super Car</h5>
              <p class="card-text">Speed, Style, and Performance all in one.</p>
              <a href="#" class="btn btn-primary">Explore</a>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow">
            <img src="image/rr.jpeg" class="card-img-top" alt="Car Image">
            <div class="card-body">
              <h5 class="card-title">Luxury Car</h5>
              <p class="card-text">Elegance and comfort built for every journey.</p>
              <a href="#" class="btn btn-primary">Explore</a>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow">
            <img src="image/tes.jpeg" class="card-img-top" alt="Car Image">
            <div class="card-body">
              <h5 class="card-title">Electric Vehicle</h5>
              <p class="card-text">Experience the future with zero emissions.</p>
              <a href="#" class="btn btn-primary">Explore</a>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card shadow">
            <img src="image/suv.jpeg" class="card-img-top" alt="Car Image">
            <div class="card-body">
              <h5 class="card-title">SUV Adventure</h5>
              <p class="card-text">Power, space, and style for every terrain.</p>
              <a href="#" class="btn btn-primary">Explore</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>


  </div>
</body>
<?php include("foot.html")
?>