<?php
session_start();

// Hardcoded users for demo (replace with DB later if needed)
$users = [
    "vishalrao34309@gmail.com" => "7986641063",
    "vikas123@gmail.com" => "123456789",
    "Chhayadeep75@gmail.com" => "7508884208",

];

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (isset($users[$email]) && $users[$email] === $password) {
        $_SESSION['email'] = $email; // store user in session
        header("Location: Presentation.php"); // redirect to homepage
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Rentify</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin:0;
      height:100vh;
      display:flex;
      justify-content:center;
      align-items:center;
      
      /* Background image */
      background-image: url('https://t4.ftcdn.net/jpg/07/38/04/47/360_F_738044728_WQl8AC5gUiU2BIG65afjeq7fnQQYUaxk.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.9); /* Semi-transparent to see background */
      padding: 30px;
      border-radius: 10px; 
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      width: 350px;
      text-align: center;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #cccccc;
      border-radius: 5px;
    }

    .btn {
      width: 100%;
      padding: 10px;
      background: #f39c12;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    .btn:hover {
      background: #e67e22;
    }

    .error {
      color: red;
      margin-bottom: 15px;
    }

    h2 {
      margin-bottom: 20px;
    }

    a {
      text-decoration: none;
      color: #f39c12;
    }

    a:hover {
      color: #e67e22;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login to Rentify</h2>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" class="btn">Login</button>
    </form>
    <p style="margin-top:10px;">Don't have an account? <a href="#">Register</a></p>
  </div>
</body>
</html>
