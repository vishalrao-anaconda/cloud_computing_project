<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php"); // redirect to login if not logged in
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rentify - Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
  <header>
    <h1>Rentify</h1>
    <nav>
      <a href="Presentation.php">Home</a>
      <a href="booking form.php">Book Now</a>
      <a href="contact.php">Contact</a>
      <a href="login.php" style="float:right; color:red;">Logout</a>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero" id="hero">
    <h2>Get Your Ride, Anytime, Anywhere</h2>
  </section>

  <!-- Vehicles -->
  <section class="vehicles" id="vehicles">
    <h2>Available Vehicles</h2>
    <div class="vehicle-list">
      <div class="card">
        <img src="https://stimg.cardekho.com/images/carexteriorimages/630x420/Mercedes-Benz/C-Class/10858/1755843786675/front-left-side-47.jpg" alt="Car">
        <div class="card-body">
          <h3>Luxury Car</h3>
          <p>₹2500/day</p>
          <a href="booking form.php" class="btn">Rent Now</a>
        </div>
      </div>
      <div class="card">
        <img src="https://img.autocarindia.com/Features/KTM%20Duke.jpg?w=700&c=1" alt="Bike">
        <div class="card-body">
          <h3>Sports Bike</h3>
          <p>₹800/day</p>
          <a href="booking form.php" class="btn">Rent Now</a>
        </div>
      </div>
      <div class="card">
        <img src="https://images.carandbike.com/bike-images/colors/bajaj/chetak/bajaj-chetak-velluto-russo.jpg?v=1677823230" alt="Scooter">
        <div class="card-body">
          <h3>Scooter</h3>
          <p>₹400/day</p>
          <a href="booking form.php" class="btn">Rent Now</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact">
    <p>&copy; 2025 Rentify | Any Query contact: +917986641063, +917710715895</p>
  </footer>
</body> 
</html>
