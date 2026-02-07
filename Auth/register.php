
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
            <img src="https://i.pinimg.com/736x/0b/71/94/0b7194ddb49346535b3a3f532f730b13.jpg" alt="" width="90px" height="90px" class="mb-2 rounded">
          </center>

          <!-- Header -->
          <h3 class="mb-1 text-center">Create Account</h3>
          <p class="text-muted text-center small mb-4">Fill in your details to register</p>

          <!-- Register Form -->
          <form action="function.php" method="post">
            <!-- Name -->        
            <div class="mb-3">
              <!-- <label for="name" class="form-label">Full Name</label> -->
              <input type="text" class="form-control shadow-none border" id="name" name="username" placeholder="Enter your full name" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
              <!-- <label for="email" class="form-label">Email address</label> -->
              <!-- error message -->
              <div id="errorMessage" class="text-danger mb-2 mt-1" style="display: none;"></div> 
              <!-- error message -->
              <input type="email" class="form-control shadow-none border" id="email" name="email" placeholder="example@mail.com" required>
            </div>

            <!-- Gender -->
            <div class="mb-3">
              <!-- <label for="gender" class="form-label">Gender</label> -->
              <select class="form-select shadow-none border" id="gender" name="gender" required>
                <option value="" disabled selected>Select your gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
              </select>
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
              <button type="submit" name="register" class="bg-etec-color border py-2 text-light rounded" id="registerBtn">
                <span class="btn text-danger">Register</span>
                <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
              </button>
            </div>
          </form>

          <!-- Footer -->
          <p class="text-center mt-3 mb-0 small">
            Already have an account? <a href="login.php" class="text-decoration-none">Login</a>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Success Modal -->
  <div class="modal fade" id="successModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow">
        <div class="modal-header bg-etec-color text-white">
          <h5 class="modal-title" id="successModalLabel">Registration Submitted</h5>
          <!-- <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button> -->
        </div>
        <div class="modal-body text-center pb-5">
          <i class="bi bi-check-circle-fill fs-1 text-etec-color mb-3"></i>
          <p class="mb-0">Your registration has been received.<br>Please wait for admin approval.</p>
        </div>
        <!-- <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-light border shadow-none" data-bs-dismiss="modal">OK</button>
        </div> -->
      </div>
    </div>
  </div>

  <!-- jQuery & Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JS -->



</body>
</html>
