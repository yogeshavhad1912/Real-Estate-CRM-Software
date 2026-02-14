
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>CRM Login</title>
  <link rel="stylesheet" href="assets/css/style.css">

<style>
  h2 {
    color: blue;
  }
  * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

body {
  height: 100vh;
  background: linear-gradient(to bottom, #9ec9ff, #eaf3ff);
  display: flex;
  align-items: center;
  justify-content: center;
}

.login-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
}

.login-card {
  background: #fff;
  width: 380px;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  text-align: center;
}

.logo h2 {
  color: #2c5db6;
  margin-bottom: 20px;
}

.login-card h3 {
  margin-bottom: 20px;
  color: #333;
}

.login-card input {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.options {
  text-align: left;
  margin-bottom: 20px;
  font-size: 14px;
  color: #555;
}

button {
  width: 100%;
  padding: 12px;
  background: #2c5db6;
  color: #fff;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
}

button:hover {
  background: #244fa1;
}

.forgot {
  display: block;
  margin-top: 15px;
  color: #2c5db6;
  text-decoration: none;
  font-size: 14px;
}

.signup {
  margin-top: 20px;
  font-size: 14px;
}

.signup a {
  color: #2c5db6;
  text-decoration: none;
  font-weight: bold;
}
</style>
/

</head>
<body>

  <div class="login-wrapper">
    <div class="login-card">
<?php if(!empty($error)) { ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
<?php } ?>
      <div class="logo">
        <h2>SHUBHANGI REALTORS</h2>
      </div>

      <h3>Login to CRM</h3>

      <form method="post">


    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">Login</button>
  </form>

        <a href="#" class="forgot">Forgot Password?</a>
      </form>

      <p class="signup">
        Don’t have an account? <a href="#">Sign Up</a>
      </p>

    </div>
  </div>

</body>
</html>
