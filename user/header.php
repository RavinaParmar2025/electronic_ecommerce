<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- font awesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Document</title>
</head>
<body>
  <?php
  session_start();
  if(isset($_SESSION['cart'])){
    $count = count($_SESSION['cart']);
    
  }
  ?>
    <nav class="navbar navbar-light bg-light">
  <div class="container-fluid font-monospace">
    <a class="navbar-brand pb-2"><img src="shoping logo.png"alt=""></a>
    <div class="d-flex">
    <a href="index.php" class="text-decoration-none pe-2"><i class="fa-solid fa-house"></i>Home</a>
    
     <a href="viewcart.php" class="text-decoration-none pe-2"><i class="fa-solid fa-cart-shopping"></i>Cart(0)|</a>
     <span>
       <a href="" class="text-decoration-none pe-2"><i class="fa-solid fa-user "></i>Hello,|
       <?php
       if(isset($_SESSION['user'])){
       echo $_SESSION['user'];
       echo"
       <a href='form/logout.php' class='text-decoration-none pe-2'><i class='fa-solid fa-right-to-bracket'></i>Logout</a>
       
       ";
       }
       else{
          echo"
            <a href='form/Ulogin.php' class='text-decoration-none pe-2'><i class='fa-solid fa-right-to-bracket'></i>Login</a>
       
          ";
       }
       ?>
       
      
        
        <a href="../admin/mystore.php" class="text-decoration-none pe-2"><i class="fa-solid fa-user-tie"></i>Admin</a>
 </span>
</nav>
</div>
 <br>
  </div>
  <div class="bg-danger  sticky-top font-monospace">
    <ul class="list-unstyled d-flex justify-content-center">
      <li ><a href="laptop.php" class="text-decoration-none text-white fw-bold fs-4 px-5">Laptop</a></li>
       <li ><a href="mobile.php" class="text-decoration-none text-white fw-bold fs-4 px-5">Mobile</a></li>
        <li ><a href="t.v.php" class="text-decoration-none text-white fw-bold fs-4 px-5">T.V</a></li>
    </ul>
  </div>
</body>
</html>