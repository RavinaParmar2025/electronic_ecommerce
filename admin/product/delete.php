<?php
include 'config.php';

// Check if ID is provided and is numeric
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // First, get the product details to delete the image file
    $stmt = $con->prepare("SELECT PImage FROM `tblproduct` WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if($product) {
        // Delete the image file if it exists
        $image_path = "image/" . $product['PImage'];
        if(file_exists($image_path)) {
            unlink($image_path);
        }
        
        // Delete the product from database
        $delete_stmt = $con->prepare("DELETE FROM `tblproduct` WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        
        if($delete_stmt->execute()) {
            // Redirect with success message
            header("Location: index.php?delete=success");
            exit();
        } else {
            // Redirect with error message
            header("Location: index.php?delete=error");
            exit();
        }
        
        $delete_stmt->close();
    } else {
        // Product not found
        header("Location: index.php?delete=notfound");
        exit();
    }
    
    $stmt->close();
} else {
    // Invalid ID
    header("Location: index.php?delete=invalid");
    exit();
}

$con->close();
?>
