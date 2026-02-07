
<!DOCTYPE html>
<html lang="en">
  
<!-- head  -->
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="shortcut icon" href="assets/etec.png" type="image/x-icon">
  <title>ETEC SYS</title>

  <!-- link bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <!-- link bootstrap -->

  <link rel="stylesheet" href="assets/css/style.css">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
</head><!-- head  -->

<body class="bg-light d-flex align-items-center justify-content-center vh-100 font-custom">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="border rounded-3 p-4 bg-white">
          
          <center>
            <img src="https://i.pinimg.com/736x/65/4c/79/654c798bdbe8e1e760a4c39c34163c33.jpg" alt="" width="90px" height="90px" class="mb-2 rounded">
          </center>  

          <!-- Header -->
          <h3 class="mb-1 text-center">Welcome Back</h3>
          <p class="text-muted text-center small mb-4">Login to continue</p>

          <!-- Login Form -->
          <form action="function.php" id="loginForm" method="post">
            <!-- Email -->

            <!-- Error message placeholder -->
            <div id="loginMessage" class="text-center mb-2 small"></div>
            <div class="mb-3">
              <!-- <label for="email" class="form-label">Email address</label> -->
              <input type="email" class="form-control shadow-none border" id="email" name="email" placeholder="example@mail.com" required>
            </div>

            <!-- Password -->
            <div class="mb-3 position-relative">
                <!-- <label for="password" class="form-label">Password</label> -->
                <div class="input-group border rounded">
                    <input type="password" class="form-control shadow-none border-0" id="password" name="password" placeholder="Enter password" required>
                    <button class="btn border-0" type="button" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            

            <!-- Submit -->
            <div class="d-grid">
              <button type="submit" id="btnLogin" name="login" class="bg-etec-color border py-2 text-light rounded">Login</button>
            </div>
          </form>


          <!-- Footer -->
          <p class="text-center mt-3 mb-0 small">
            Don’t have an account? <a href="register.php" class="text-decoration-none">Register</a>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap + jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>=
</body>
</html>
