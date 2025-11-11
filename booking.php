<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect booking form data
    $fullname = htmlspecialchars($_POST['Fullname']);
    $email = htmlspecialchars($_POST['Email']);
    $date = htmlspecialchars($_POST['Date']);
    $days = htmlspecialchars($_POST['Days']); // ✅ added days
    $address = htmlspecialchars($_POST['Address']);
    $vehicle = htmlspecialchars($_POST['vehicle']);
} else {
    // If someone tries to open booking.php directly without submitting form
    header("Location: presentation.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Confirmation</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      
      /* ✅ Background image */
      background-image: url('https://img.freepik.com/free-photo/stylish-elegant-woman-car-salon_1157-20980.jpg?semt=ais_hybrid&w=740&q=80');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;

      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      max-width: 600px;
      background: rgba(255, 255, 255, 0.9); /* semi-transparent for readability */
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      text-align: center;
    }

    h2 {
      color: #2c3e50;
      margin-bottom: 20px;
    }

    p {
      margin: 8px 0;
      font-size: 16px;
    }

    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #f39c12;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }

    .btn:hover {
      background: #e67e22;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>🎉 Booking Confirmed!</h2>
    <p><strong>Name:</strong> <?php echo $fullname; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Date:</strong> <?php echo $date; ?></p>
    <p><strong>Number of Days:</strong> <?php echo $days; ?></p> <!-- ✅ show days -->
    <p><strong>Delivery Point:</strong> <?php echo $address; ?></p>
    <p><strong>Vehicle:</strong> <?php echo $vehicle; ?></p>
    
    <a href="presentation.php" class="btn">← Back to Home</a>
  </div>
</body>
</html>
