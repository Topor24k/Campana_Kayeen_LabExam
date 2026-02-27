<?php
session_start();

$conn = mysqli_connect("localhost:3307", "root", "", "user_account");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$email = "";
$password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill in all fields!');</script>";
    } else {

        $query = "SELECT id, fullname, password FROM users WHERE email=?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['fullname'] = $row['fullname'];

                echo "<script>
                        alert('Login Successful!');
                        window.location.href='dashboard.php';
                      </script>";
                exit();

            } else {
                echo "<script>alert('Incorrect password!');</script>";
            }

        } else {
            echo "<script>alert('Email not registered!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: url('Assets/Main Background.png') no-repeat center/cover;
  display: flex;
  justify-content: flex-start;
  align-items: center;
  height: 100vh;
  padding-left: 220px;
  overflow-x: hidden;
}

.slide-in-left {
  animation: slideLeft 0.6s ease forwards;
}

@keyframes slideLeft {
  from {
    transform: translateX(-100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

.second-container {
  position: relative;
  width: 450.04px;
  height: 707.87px;
  background: #FFFFFF;
  border-radius: 16px;
  overflow: hidden;
  background: url('Assets/Log In.png') no-repeat center/contain;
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

.header {
  position: absolute;
  top: 30px;
  left: 50%;
  transform: translateX(-50%);
  width: 254px;
  height: 116px;
}

.form-section {
  position: absolute;
  top: 210px;
  left: 0;
  width: 100%;
  height: 490px;
  border-radius: 0 0 16px 16px;
  padding-top: 50px;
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
  margin-top: 75px;
  cursor: pointer;
}

.sign-btn span {
  font-size: 16px;
  font-weight: 600;
  color: #fff;
  opacity: 0.9;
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

.signin {
  font-size: 12px;
  text-align: center;
  margin-top: 10px;
  color: rgba(0,0,0,0.7);
}

.sign-btn:hover {
  opacity: 0.9;
  transition-duration: 0.30s;
}

.forgot-password-label {
  display: flex;
  flex-direction: row;
  justify-content: flex-end;
  align-items: center;
  padding: 3.35px;
  gap: 3.35px;
  position: absolute;
  width: 327.68px;
  left: 75px;
}

.forgot-password {
  width: 125px;
  height: 20px;
  font-family: 'Poppins', sans-serif;
  font-style: normal;
  font-weight: 500;
  font-size: 14px;
  line-height: 23px;
  text-align: center;
  color: rgba(0, 0, 0, 0.6);
  opacity: 0.7;
  cursor: pointer;
}

.forgot-password:hover {
  opacity: 1;
  transition-duration: 0.20s;
}

.signup-link {
  color: #30313A;
  font-weight: 500;
  text-decoration: none;
}
</style>

</head>
<body>
  <div class="first-container slide-in-left">
  <div class="second-container">
      <div class="header"></div>
        <div class="form-section">
            <form method="POST">
                <div class="input-box">
                    <img src="Assets/Icon (Email).png" alt="Email">
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" placeholder="Email" required>
                </div>

                <div class="input-box">
                    <img src="Assets/Icon (Password).png" alt="Password">
                    <input type="password" name="password" value="<?php echo htmlspecialchars($password ?? ''); ?>" placeholder="Password" required>
                </div>

                <div class="forgot-password-label">
                    <div class="forgot-password">Forgot Password?</div>
                </div>

                <button type="submit" class="sign-btn">
                    <span>SIGN IN</span>
                </button>
            </form>

            <div class="social-login">
                <div class="divider">
                    <hr><span>or</span><hr>
                </div>

                <div class="social-icons">
                    <img src="Assets/Icon (Facebook).png" alt="Facebook">
                    <img src="Assets/Icon (Apple).png" alt="Apple">
                    <img src="Assets/Icon (Gmail).png" alt="Google">
                </div>
                <div class="signin">
                    Don’t have an account?
                    <a href="SignUp.php" class="signup-link">Sign Up</a>
                </div>
            </div>
        </div>
      </div>
  </div>
  </div>
</body>
</html>