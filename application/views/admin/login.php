<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Login</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-top: 50px;
    }

    .login-form {
      max-width: 400px;
      margin: 30px auto;
      padding: 30px 25px;
      background: #fff;
      border: 2px solid #000;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .login-form label {
      font-weight: bold;
      display: block;
      margin-bottom: 6px;
      color: #111;
    }

    .login-form input[type="email"],
    .login-form input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      box-sizing: border-box;
    }

    .login-form input:focus {
      border-color: #3498db;
      outline: none;
    }

    .login-form button {
      width: 100%;
      background-color: #007bff;
      color: #fff;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-form button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <h1>User Login</h1>

  <form action="<?= base_url('admin/save_admin') ?>" method="post" class="login-form">
    <label for="admin_email">Enter Your Email</label>
    <input type="email" name="admin_email" id="admin_email" required>

    <label for="admin_password">Enter Your Password</label>
    <input type="password" name="admin_password" id="admin_password" required>

    <button type="submit">Login</button>
  </form>

</body>
</html>
