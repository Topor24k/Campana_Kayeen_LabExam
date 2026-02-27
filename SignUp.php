<?php
$conn = mysqli_connect("localhost:3307", "root", "", "user_account");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = "";
$fullname = "";
$email = "";
$password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username)) {
        echo "<script>alert('Username is required!');</script>";
    } elseif (preg_match('/\s/', $username)) {
        echo "<script>alert('Username should not contain spaces!');</script>";
    } elseif(preg_match('/[0-9]/', $fullname)) {
        echo "<script>alert('Full Name should not contain numbers!');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@gmail.com')) {
        echo "<script>alert('Email must be a valid Gmail address!');</script>";
    } elseif (strlen($password) < 8) {
        echo "<script>alert('Password must be at least 8 characters!');</script>";
    } else {

        $check = "SELECT id FROM users WHERE email=? OR username=?";
        $stmt = mysqli_prepare($conn, $check);
        mysqli_stmt_bind_param($stmt, "ss", $email, $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            echo "<script>alert('Email or Username already registered!');</script>";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = "INSERT INTO users (username, fullname, email, password) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert);
            mysqli_stmt_bind_param($stmt, "ssss", $username, $fullname, $email, $hashed);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Registration successful!'); window.location.href='SignIn.php';</script>";
            } else {
                echo "<script>alert('Error occurred. Try again!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url('Assets/Main Background.png') no-repeat center/cover;
    display: flex;
    justify-content: flex-end; 
    align-items: center;
    height: 100vh;
    padding-right: 220px;
    overflow-x: hidden;
}

.slide-in-right {
  animation: slideRight 0.6s ease forwards;
}

@keyframes slideRight {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

.slide-out-right {
  animation: slideOutRight 0.6s ease forwards;
}

@keyframes slideOutRight {
  from {
    transform: translateX(0);
    opacity: 1;
  }
  to {
    transform: translateX(100%);
    opacity: 0;
  }
}

.first-container {
    position: relative;
    width: 624px;
    height: 939.69px;
    border-radius: 16px;
    overflow: hidden;
    background: url('Assets/Login Background.png') no-repeat center/contain;
    display: flex;
    justify-content: center;
    align-items: center; 
}

.second-container {
    position: relative;
    width: 450.04px;
    height: 707.87px;
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    background: url('Assets/Log In.png') no-repeat center/contain;
    padding-top: 150px;
    box-sizing: border-box;
}
.form-section {
    margin-top: 118px;
}

.input-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border-radius: 7px;
    width: 328px;
    height: 45px;
    margin: 10px auto;
    padding: 0 16px;
    border: 1px solid #ccc;
    transition: all 0.3s ease;
}

.input-box:hover {
    border-color: #30313A;
    box-shadow: 0 0 8px rgba(48, 49, 58, 0.2);
    transform: translateY(-2px);
}

.input-box:focus-within {
    border-color: #30313A;
    box-shadow: 0 0 10px rgba(48, 49, 58, 0.35);
}

.input-box img {
    width: 18px;
    height: 18px;
    opacity: 0.8;
}

.input-box input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 14px;
    font-family: 'Poppins', sans-serif;
    opacity: 0.8;
}

.sign-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    background: #30313A;
    border-radius: 7px;
    width: 360px;
    height: 45px;
    margin: 20px auto;
    margin-top: 20px;
    cursor: pointer;
}

.sign-btn span {
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    opacity: 0.9;
}

.sign-btn:hover {
    opacity: 0.9;
}

.message {
    text-align: center;
    font-size: 14px;
    margin-bottom: 10px;
}

.message.success { color: green; }
.message.error { color: red; }

.signup {
    font-size: 12px;
    text-align: center;
    margin-top: 10px;
    color: rgba(0,0,0,0.7);
}

.social-login {
    margin-top: 20px;
    text-align: center;
}

.divider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
    padding: 0 16px;
}

.divider span {
    font-size: 12px;
    color: rgba(0,0,0,0.7);
}

.divider hr {
    flex: 1;
    border: 1px solid rgba(0,0,0,0.7);
}

.social-icons {
    display: flex;
    justify-content: center;
    gap: 27px;
    margin-bottom: 20px;
}

.social-icons img {
    width: 28px;
    height: 28px;
    cursor: pointer;
}

.social-icons img:hover {
    transform: scale(1.2);
    opacity: 0.8;
    transition-duration: 0.30s;
}

.login-link {
    color: #30313A;
    font-weight: 500;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="first-container slide-in-right">
    <div class="second-container">
      <div class="form-section">
        <form method="POST">
            <div class="input-box">
                <img src="Assets/Icon (Fullname).png" alt="User">
                <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" placeholder="Username" required>
            </div>
            <div class="input-box">
                <img src="Assets/Icon (Fullname).png" alt="Name">
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($fullname ?? ''); ?>" placeholder="Full Name" required>
            </div>
            <div class="input-box">
                <img src="Assets/Icon (Email).png" alt="Email">
                <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" placeholder="Email" required>
            </div>
            <div class="input-box">
                <img src="Assets/Icon (Password).png" alt="Password">
                <input type="password" name="password" value="<?php echo htmlspecialchars($password ?? ''); ?>" placeholder="Password" required>
            </div>
            <button type="submit" class="sign-btn"><span>SIGN UP</span></button>
        </form>
      </div>
        <div class="social-login">
            <div class="divider">
                <hr><span>or</span><hr>
            </div>
            <div class="social-icons">
                <img src="Assets/Icon (Facebook).png" alt="Facebook">
                <img src="Assets/Icon (Apple).png" alt="Apple">
                <img src="Assets/Icon (Gmail).png" alt="Google">
            </div>
            <div class="signup">Already have an account? <a href="SignIn.php" class="login-link">Login here</a></div>
        </div>
    </div>
</div>

</body>
</html>
