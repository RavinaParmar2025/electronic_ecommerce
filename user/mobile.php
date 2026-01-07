<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home page</title>
    <?php include 'header.php'; ?>
</head>
<body>
  <div class="container-fluid">
   <div class="col-md">
    <div class="row">

    <h1 class="text-warning font-monospace text-center my-3">Mobile</h1>
      <?php
       include 'config.php';
       $Record = mysqli_query($con, "SELECT * FROM tblproduct");
       while($row = mysqli_fetch_array($Record)){
        $check_page = $row['PCatagery'];
        if($check_page === 'Mobile'){
       
 echo "
     <div class='col-md-6 col-lg-4 m-auto mb-3'> 
      <form action='insertcart.php' method='POST'>
        <div class='card m-auto' style='width: 18rem;'>
          <img src='../admin/product/$row[Pimage]' class='card-img-top'>
          <div class='card-body text-center'>
            <h5 class='card-title text-danger fs-4 fw-bold'>$row[PName]</h5>
           <p class='card-text'>";?>RS:<?php  echo number_format($row['PPrice'],2)?> <?php echo"</p>

            <input type='hidden' name='PName' value='$row[PName]'>
            <input type='hidden' name='PPrice' value='$row[PPrice]'>
            <input type='number' name='PQuantity' value=' min='1' max='20''class='form-control mb-2' placeholder='Quantity'>
            <br>
            <br>
            <button type='submit' name='addcart' class='btn btn-warning text-white w-100'>
              Add to cart
            </button>
          </div>
        </div>
      </form>
     </div>
    "; 
       }
       }
      ?>
    </div>
   </div> 
  </div>
   <?php
  include 'footer.php';
  ?>
</body>
</html>
