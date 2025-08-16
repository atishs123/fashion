<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Signup</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/signup.css') ?>">
  
</head>
<body>


  <!-- Form Section -->
  <div class="form-section">
    <h2>Signup</h2>
    <form action="<?=base_url()?>user/save_account" method="post">
      <div class="mb-3">
        <label for="signupName" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="signupName" name="user_name" placeholder="Enter your name" required>
      </div>
      <div class="mb-3">
        <label for="signupEmail" class="form-label">Email address</label>
        <input type="email" class="form-control" id="signupEmail" name="user_email" placeholder="Enter email" required>
      </div>
      <div class="mb-3 password-input-container">
        <label for="signupPassword" class="form-label">Password</label>
        <input type="password" class="form-control" id="signupPassword" name="user_password" placeholder="Password" required>
        <button type="button" class="password-toggle"></button>
      </div>
      <button type="submit" class="btn btn-primary w-100">Signup</button>
    </form>
    <p class="mt-3 text-center">Already have an account? 
      <a href="<?=base_url('user/login')?>" class="switch-link">Login</a>
    </p>
  </div>
</div>

</script>

</body>
</html>