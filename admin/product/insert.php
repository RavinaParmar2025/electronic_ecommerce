<?php
 if(isset($_POST['submit'])){
      include'config.php';
    $product_name= $_POST['pname'];
     $product_price= $_POST['pprice'];
     $product_image= $_FILES['pimage'];
    // print_r($product_image);
    $image_loc = $_FILES['pimage'] ['tmp_name'];
    $image_name = $_FILES['pimage'] ['name'] ;
     $img_des = "image/" .$image_name;
    move_uploaded_file($image_loc,"image/".$image_name) ;
        $product_categery = $_POST['pages'];
   
    //insert product
   // mysqli_query($con,"INSERT INTO `tblproduct`(`PName`, `PPrice`, `Pimage`, `PCatagory`) VALUES ('$product_name','$product_price','$img_des','$product_category')");
      mysqli_query($con, "INSERT INTO `tblproduct` (`PName`, `PPrice`, `Pimage`, `PCatagery`) 
                        VALUES ('$product_name', '$product_price', '$img_des', '$product_categery')");

 }
 ?>
 <!--fech data -->
 <table class="table table-hover">
  
</table>