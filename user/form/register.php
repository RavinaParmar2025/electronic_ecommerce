<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rgister form</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
     <div class="container">
        <div class="row">
            <div class="col-md-6 m-auto mt-5 bg-white shadow font-monospace border border-info">
                <p class=" text-warning fs-3 fw-bold my-3 text-center">User Register</p>
                <form action="insert.php" method="POST">
                    <div class="mb-3">
                        <label for="">UserName:  </label>
                        <input type="text" name="name"placeholder="Enter user name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">UserEmail:  </label>
                        <input type="text" name="email"placeholder="Enter user Email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">UserNumber:  </label>
                        <input type="number" name="number"placeholder="Enter user number" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">UserPassword:  </label>
                        <input type="password" name="password"placeholder="Enter user Password" class="form-control">
                    </div>
                    <div class="mb-3">
                    <button class="w-100 bg-warning fs-4 text-white" name="submit"><a href="ulogin.php"  class="text-decoration-none text-white">REGISTER</a></button>
                    </div>
                     <div class="mb-3">
                    <button class="w-100 bg-danger fs-4 text-white"> <a href="ulogin.php" class="text-decoration-none text-white">ALREADY ACCOUNT</a></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>