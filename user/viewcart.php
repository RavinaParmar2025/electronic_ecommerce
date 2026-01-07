<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>viewcart</title>
</head>
<body>

<?php
 include 'header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-lg-12 text-center bg-light mb-5">
            <h1 class="text-warning">Mycart</h1>
        </div>
    </div>
</div> 

<div class="container-fluid">
    <div class="row justify-content-around">
        <div class="col-sm-12 col-md-6 col-lg-9">
            <table class="table table-bordered text-center">
                <thead class="bg-danger text-white fs-5">
                    <tr>
                        <th>Serial No</th>
                        <th>Product Name</th>
                        <th>Product Price</th>
                        <th>Product Quantity</th>
                        <th>Total Price</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                      $total = 0;
                      if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                          foreach ($_SESSION['cart'] as $key => $value) {
                              $i = $key + 1;
                             $pTotal = (float)$value['Productprice'] * (int)$value['ProductQuantity'];
                              $total += $pTotal;

                              echo "
                              <form action='insertcart.php' method='POST'>
                                  <tr>
                                      <td>$i</td>
                                      <td>
                                          <input type='hidden' name='PName' value='{$value['Productname']}'>
                                          {$value['Productname']}
                                      </td>
                                      <td>
                                          <input type='hidden' name='PPrice' value='{$value['Productprice']}'>
                                          {$value['Productprice']}
                                      </td>
                                      <td>
                                          <input type='number' name='PQuantity' value='{$value['ProductQuantity']}' min='1' max='20'>
                                      </td>
                                      <td>$pTotal</td>
                                      <td>
                                          <button type='submit' name='update' class='btn btn-warning'>Update</button>
                                      </td>
                                      <td>
                                          <button type='submit' name='remove' class='btn btn-danger'>Delete</button>
                                          <input type='hidden' name='item' value='{$value['Productname']}'>
                                      </td>
                                  </tr>
                              </form>
                              ";
                          }
                      } else {
                          echo "<tr><td colspan='7'>Your cart is empty</td></tr>";
                      }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-3 text-center">
            <h3>TOTAL</h3>
            <h1 class="bg-danger text-white p-2">
                <?php echo number_format($total, 2); ?>
            </h1>
        </div>
    </div>
</div>
</body>
</html>
