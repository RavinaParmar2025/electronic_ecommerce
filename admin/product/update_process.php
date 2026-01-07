<?php
include 'config.php';

// Check if form is submitted
if(isset($_POST['submit'])) {
    $id = intval($_POST['id']);
    $pname = mysqli_real_escape_string($con, $_POST['pname']);
    $pprice = floatval($_POST['pprice']);
    $pcategory = mysqli_real_escape_string($con, $_POST['pages']);
    
    // Handle file upload if a new image is provided
    if(!empty($_FILES['pimage']['name'])) {
        $pimage = $_FILES['pimage']['name'];
        $temp_name = $_FILES['pimage']['tmp_name'];
        $folder = "image/" . $pimage;
        
        // Move uploaded file
        if(move_uploaded_file($temp_name, $folder)) {
            // Update with new image
            $update_sql = "UPDATE `tblproduct` SET `PName`=?, `PPrice`=?, `PImage`=?, `PCatagery`=? WHERE `id`=?";
            $stmt = $con->prepare($update_sql);
            $stmt->bind_param("sdssi", $pname, $pprice, $pimage, $pcategory, $id);
        } else {
            die("Error uploading file");
        }
    } else {
        // Update without changing the image
        $update_sql = "UPDATE `tblproduct` SET `PName`=?, `PPrice`=?, `PCatagery`=? WHERE `id`=?";
        $stmt = $con->prepare($update_sql);
        $stmt->bind_param("sdsi", $pname, $pprice, $pcategory, $id);
    }
    
    // Execute the update query
    if($stmt->execute()) {
        // Redirect to index.php with success message
        header("Location: index.php?update=success");
        exit();
    } else {
        die("Error updating product: " . $con->error);
    }
    
    $stmt->close();
    $con->close();
} else {
    // If form is not submitted, redirect to index.php
    header("Location: index.php");
    exit();
}
?>
