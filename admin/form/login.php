<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
        <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="bg-secondary">
    <div class="container">
    <div class="row">
        
      <div class="col-md-6 font-monospace  shadow bg-white p-3 m-auto border border-primary mt-3">

      

    <form action="login1.php" method="POST">

    <div class="mb-3">
       <p class="text-center  text-decoretion-none fw-bold fs-3 text-warning">Login:</p>
</div>
<div class="mb-3">
 
  <label  class="form-label">UserName:</label>
  <input type="text" class="form-control" name="Username" placeholder="enter Username">
</div>
<div class="mb-3">
 
  <label class="form-label">password:</label>
  <input type="password" class="form-control" name="Userpassword" placeholder="Enter password">
</div>

<button  class="bg-danger fs-4 fa-bold my-3 from-control text-white">Login</button>

</form>
</div>
</div>
</body>
</html>