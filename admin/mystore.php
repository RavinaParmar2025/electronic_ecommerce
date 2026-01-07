<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- font awesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>Admin home page</title>
</head>
<?php
session_start();
if(!$_SESSION['ravina']){
  header("Location:form/login.php");
}
?>
<body>
    <nav class="navbar navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand"><h1>MY STORE</h1></a>
    
 <!--  <form class="d-flex">
      <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success" type="submit">Search</button>
    </form>-->
    <span>
    
        <i class="fa-solid fa-user"></i>
          Hello,|<?php echo $_SESSION['ravina']; ?>
                  <i class="fa-solid fa-right-from-bracket"></i>
       <a href="form/logout.php" class="text-decorestion-none text-black">logout</a>
       |
       <i class="fa-solid fa-circle-user"></i>
        <a href="form/logout.php">login</a>
        <!--<a href=""></a>
        <a href="logout"></a>-->
</span>
  </div>
</nav>
<div>
    <h2 class="text-center">Dashbord<h2>
</div>

<div class=" bg-danger text-center ">

        <a href="product/index.php" class="text-white text decoration-none fs-4 fw-bold px-5 ">Add post</a>
        <a href="user.php" class="text-white text decoration-none fs-4 fw-bold px-5 ">User</a>



</div>
</body>
</html>