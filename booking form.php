<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Booking Form -->
  <section class="booking" id="booking">
    <h2>Book Your Vehicle</h2>
    <form action="booking.php" method="POST">
      <input type="text" name="Fullname" placeholder="Full Name" required>
      <input type="email" name="Email" placeholder="Email" required>
      <input type="date" name="Date" required>
      <input type="number" name="Days" placeholder="Number of Days" min="1" required>
      <input type="text" name="Address" placeholder="Vehicle Delivery Point" required>

      <select name="vehicle" required>
        <option value="">Select Vehicle</option>
        <option value="Luxury Car">Luxury Car</option>
        <option value="Sports Bike">Sports Bike</option>
        <option value="Scooter">Scooter</option>
      </select>
      <button type="submit" class="btn">Confirm Booking</button>
    </form>
  </section>
</body>
</html>

