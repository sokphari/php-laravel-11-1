<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <h3 class="text-center">Form Register</h3>
        <form action="../Controller/authcontroller.php" method="post">
            <div class="my-3 form-group">
                <input type="text" class="form-control" name="name" id="">
            </div>

            <div class="my-3 form-group">
                <input type="text" class="form-control" name="gender" id="">
            </div>

            <div class="my-3 form-group">
            <input type="email" class="form-control" name="email" id="">
            </div>

            <div class="my-3 form-group">
                <input type="password" class="form-control" name="password" minlength="6" id="">
            </div>

            <div class="my-3 form-group d-flex justify-content-center">
                <button type="submit" class="btn btn-warning" name="register">register</button>
            </div>
        </form>
    </div>
</body>

</html>