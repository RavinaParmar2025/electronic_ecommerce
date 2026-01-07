<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Update</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body> 
    <?php
    include 'config.php';
    
    // Check if ID exists and is numeric
    if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        die('Invalid product ID');
    }
    
    $ID = intval($_GET['id']); // Convert to integer for safety
    
    // Prepare and execute the query using prepared statement
    $stmt = $con->prepare("SELECT * FROM `tblproduct` WHERE id = ?");
    $stmt->bind_param("i", $ID);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    // Check if product exists
    if(!$data) {
        die('Product not found');
    }
    $stmt->close();
    ?>

<div class="container">
  <div class="row">
    <div class="col-md-6 m-auto  border border-primary mt-3 p-4 rounded">

      <form action="update_process.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <div class="mb-3">
          <p class="text-center fw-bold fs-3 text-warning">Product Update</p>
        </div>

        <div class="mb-3">
          <label class="form-label">Product Name:</label>
          <input type="text" value="<?php echo $data['PName'] ?>"
           class="form-control" name="pname" placeholder="Enter product name">
        </div>

        <div class="mb-3">
          <label class="form-label">Product Price:</label>
          <input type="text" value="<?php echo $data['PPrice']; ?>" class="form-control" name="pprice" placeholder="Enter product price">
        </div>

        <div class="mb-3">
          <label class="form-label">Add Product Image:</label>
          <input type="file" class="form-control" name="pimage"><br>

        </div>

        <div class="mb-3">
          <label class="form-label">Select Page Category:</label>
          <select class="form-select" name="pages"> 
            <option value="home" <?php echo ($data['PCatagery'] == 'home') ? 'selected' : ''; ?>>Home</option>
            <option value="Mobile" <?php echo ($data['PCatagery'] == 'Mobile') ? 'selected' : ''; ?>>Mobile</option>
            <option value="Laptop" <?php echo ($data['PCatagery'] == 'Laptop') ? 'selected' : ''; ?>>Laptop</option>
            <option value="T.V" <?php echo ($data['PCatagery'] == 'T.V') ? 'selected' : ''; ?>>T.V</option>
          </select>
        </div>

        <button type="submit" name="submit" class="btn btn-danger w-100 fs-5 fw-bold my-3">
          Update Product
        </button>
        <a href="index.php" class="btn btn-secondary w-100 fs-5 fw-bold my-3">Cancel</a>

      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS (optional for dropdowns, modal, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
