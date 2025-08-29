<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>2GO Integrated Cargo Management System</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<style>
/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

/* Body & Background */
body {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #e754ab, #d63384);
  position: relative;
  overflow: hidden;
}

/* Decorative shapes */
body::before {
  content: "";
  position: absolute;
  width: 600px;
  height: 600px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 50%;
  top: -150px;
  left: -150px;
}
body::after {
  content: "";
  position: absolute;
  width: 500px;
  height: 500px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 50%;
  bottom: -100px;
  right: -100px;
}

/* Container */
.login-container {
  position: relative;
  z-index: 1;
  background: #fff;
  border-radius: 16px;
  padding: 3rem 2rem;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.25);
  text-align: center;
  animation: fadeIn 1s ease-in-out;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.login-container:hover {
  transform: translateY(-5px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

/* Fade in animation */
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(-20px);}
  to {opacity: 1; transform: translateY(0);}
}

/* Logo */
.logo {
  width: 120px;
  margin: 0 auto 1.5rem auto;
  display: block;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Heading */
.login-container h1 {
  color: #d63384;
  margin-bottom: 2rem;
  font-size: 1.8rem;
  font-weight: bold;
}

/* Floating labels form */
.login-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  text-align: left;
}

.form-group {
  position: relative;
}

.form-group input {
  width: 100%;
  padding: 1rem 0.75rem 0.25rem 0.75rem;
  border-radius: 10px;
  border: 1px solid #ccc;
  outline: none;
  font-size: 1rem;
  transition: all 0.3s;
}

.form-group label {
  position: absolute;
  top: 50%;
  left: 0.75rem;
  transform: translateY(-50%);
  color: #d63384;
  font-weight: 500;
  pointer-events: none;
  transition: 0.3s ease all;
}

/* Move label up on focus or input */
.form-group input:focus + label,
.form-group input:not(:placeholder-shown) + label {
  top: -0.5rem;
  font-size: 0.85rem;
  background: #fff;
  padding: 0 0.25rem;
  color: #e754ab;
}

/* Input focus border */
.form-group input:focus {
  border-color: #e754ab;
  box-shadow: 0 0 5px rgba(231, 84, 171, 0.5);
}

/* Icons in labels */
.form-group label i {
  margin-right: 0.5rem;
  color: #e754ab;
}

/* Button */
.btn-login {
  width: 100%;
  padding: 1rem;
  background: linear-gradient(135deg, #e754ab, #d63384);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-login:hover {
  background: linear-gradient(135deg, #d63384, #c2256f);
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(215,51,132,0.4);
}

/* Footer */
.login-footer {
  margin-top: 1.5rem;
  font-size: 0.85rem;
  color: #888;
  text-align: center;
}

/* Mobile */
@media (max-width: 500px) {
  .login-container {
    padding: 2rem 1.5rem;
  }
  .logo {
    width: 100px;
  }
}
</style>
</head>
<body>

<div class="login-container">
  <!-- Correct relative path for logo -->
  <img src="img/OIP.jpg" alt="2GO Logo" class="logo">
  <h1>Admin Access</h1>
  <form action="auth.php" method="POST" class="login-form">
    <div class="form-group">
      <input type="text" id="username" name="username" placeholder=" " required>
      <label for="username"><i class="fas fa-envelope"></i>Email</label>
    </div>
    <div class="form-group">
      <input type="password" id="password" name="password" placeholder=" " required>
      <label for="password"><i class="fas fa-lock"></i>Password</label>
    </div>
    <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</button>
  </form>
  <div class="login-footer">
    &copy; 2025 2GO Integrated Cargo Management System
  </div>
</div>

</body>
</html>
