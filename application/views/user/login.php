<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>"?>

</head>
<body>
  <!-- Form Section -->
  <div class="form-section">
    <h2>Login</h2>
    <form action="<?=base_url()?>user/login_process" method="post">

      <div class="mb-3">
        <label for="loginEmail" class="form-label">Email address</label>
        <input type="email" class="form-control" id="loginEmail" name="user_email" placeholder="Enter email" required>
      </div>

      <div class="mb-3 password-input-container">
        <label for="loginPassword" class="form-label">Password</label>
        <input type="password" class="form-control" id="loginPassword" name="user_password" placeholder="Password" required>
        <button type="button" class="password-toggle"></button>
      </div>

      <button type="submit" class="btn btn-primary w-100">Login</button>

    </form>
    <p class="mt-3 text-center">
      <a href="forgate_password" class="switch-link">Forgot Password?</a>
    </p>
    <p class="mt-2 text-center">Don't have an account? 
      <a href="<?=base_url('user/signup')?>" class="switch-link">Signup</a>
    </p>
  </div>
</div>


<script>
  // Password toggle functionality
  document.querySelector('.password-toggle').addEventListener('click', function() {
    const passwordInput = document.getElementById('loginPassword');
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      this.textContent = '🙈';
    } else {
      passwordInput.type = 'password';
      this.textContent = '👁️';
    }
  });
</script>

</body>
</html>