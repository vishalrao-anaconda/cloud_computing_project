<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Vehicles - VehicleRental</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {font-family: Arial, sans-serif; margin:0; padding:0; background:#f4f4f9;}
    header {background:#2c3e50; padding:20px; color:#fff;}
    nav a {color:#fff; margin:0 15px; text-decoration:none;}
    .vehicles-page {max-width:1100px; margin:40px auto; padding:20px;}
    h2 {text-align:center; margin-bottom:30px;}
    .grid {display:grid; grid-template-columns: repeat(auto-fit,minmax(300px,1fr)); gap:20px;}
    .card {background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);}
    .card img {width:100%; height:200px; object-fit:cover;}
    .card-body {padding:15px;}
    .card-body h3 {margin:0 0 10px;}
    .card-body p {margin:0 0 15px;}
    .btn {display:inline-block; padding:8px 15px; background:#f39c12; color:#fff; text-decoration:none; border-radius:5px;}
    .btn:hover {background:#e67e22;}
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <h1>VehicleRental</h1>
    <nav>
      <a href="Presentation.php">Home</a>
      <a href="vehicles.php">Vehicles</a>
      <a href="Presentation.php#booking">Book Now</a>
      <a href="Presentation.php#contact">Contact</a>
    </nav>
  </header>

  <!-- Vehicles Page -->
  <section class="vehicles-page">
    <h2>Choose from Our Wide Range of Vehicles</h2>
    <div class="grid">
      <div class="card">
        <img src="https://images.unsplash.com/photo-1605559424843-76eafcda853a" alt="Car">
        <div class="card-body">
          <h3>Luxury Car</h3>
          <p>Premium comfort and style for city rides or business trips.</p>
          <p><strong>₹2500/day</strong></p>
          <a href="Presentation.php#booking" class="btn">Book Now</a>
        </div>
      </div>
      <div class="card">
        <img src="https://images.unsplash.com/photo-1503736334956-4c8f8e92946d" alt="Bike">
        <div class="card-body">
          <h3>Sports Bike</h3>
          <p>High performance bike for thrilling rides.</p>
          <p><strong>₹800/day</strong></p>
          <a href="Presentation.php#booking" class="btn">Book Now</a>
        </div>
      </div>
      <div class="card">
        <img src="https://images.unsplash.com/photo-1617814071920-09f70f9137a9" alt="Scooter">
        <div class="card-body">
          <h3>Scooter</h3>
          <p>Affordable and easy to ride, best for short distances.</p>
          <p><strong>₹400/day</strong></p>
          <a href="Presentation.php#booking" class="btn">Book Now</a>
        </div>
      </div>
      <div class="card">
        <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d" alt="SUV">
        <div class="card-body">
          <h3>SUV</h3>
          <p>Spacious and powerful, perfect for family trips.</p>
          <p><strong>₹3500/day</strong></p>
          <a href="Presentation.php#booking" class="btn">Book Now</a>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
