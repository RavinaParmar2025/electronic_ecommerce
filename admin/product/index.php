<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Product</title>
</head>
<body>
  <div class="container">
    <div class="row">
      <div class="col-md-6 m-auto border border-primary mt-3">

      

    <form action="insert.php" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
       <p class="text-center fw-bold fs-3 text-warning">product Detial:</p>
</div>
<div class="mb-3">
 
  <label  class="form-label">product Name:</label>
  <input type="text" class="form-control" name="pname" placeholder="enter product name">
</div>
<div class="mb-3">
 
  <label class="form-label">product price:</label>
  <input type="text" class="form-control" name="pprice" placeholder="Enter product price">
</div>
<div class="mb-3">
 
  <label class="form-label"> Add product Image:</label>
  <input type="file" class="form-control" name="pimage" >
</div>
<label class="form-label">Select page category:</label>
<select class="form-select" name="pages">
  <option value="home">Home</option>
  <option value="Mobile">Mobile</option>
  <option value="Laptop">Laptop</option>
  <option value="T.V">T.V</option>


</select>

<button name="submit" class="bg-danger fs-4 fa-bold my-3 from-control text-white">Upload</button>

</form>
</div>
</div>
</div>
<!--fech data -->
<div class="container">
  <div class="row">
    <div class="col-md-10   m-auto">
 <table class="table  border border-warning table-hover border my-5">
  <thead class="bg-dark text-white fs-5 font-monospace text-center " >
    <th>Id</th>
    <th>Name</th>
    <th>Price</th>
    <th>Image</th>
    <th>category</th>
    <th>Delete</th>
    <th>Update</th>
</thead>

<tbody class="text-center">
  <?php
  include 'config.php';
  $_Record = mysqli_query($con,"SELECT * FROM `tblproduct` ");
     while($row = mysqli_fetch_array( $_Record))
      echo "
    <tr>
  <td>$row[id]</td>
  <td>$row[PName]</td>
  <td>$row[PPrice]</td>
  <td><img src='$row[Pimage]'height='90px'width='200px' > </td>
  <td>$row[PCatagery]</td>
  <td><a href='delete.php?id=$row[id]' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a></td>
  <td><a href='update.php?id=$row[id]' class='btn btn-info'>Update</a></td>
</tr>";
  ?>
</tbody>
</table>  
</div>
</div>
</div>  
</body>
</html>