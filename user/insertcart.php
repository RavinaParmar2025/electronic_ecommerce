<?php
session_start();

if (isset($_SESSION['user'])) {
    $product_name = $_POST['PName'];
    $product_price = $_POST['PPrice'];
    $product_quantity = $_POST['PQuantity'];

    // If cart is not created, initialize
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if product already exists
    if (isset($_POST['addcart'])) {
    $check_product = array_column($_SESSION['cart'], 'Productname');
    if (in_array($product_name, $check_product)) {
        echo "
        <script>
        alert('Product already added');
        window.location.href = 'laptop.php';
        </script>";
    } else {
        $_SESSION['cart'][] = array(
            'Productname' => $product_name,
            'Productprice' => $product_price,
            'ProductQuantity' => $product_quantity
        );
        header('Location: viewcart.php');
        exit();
    }
}

// Remove product
if (isset($_POST['remove'])) {
    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['Productname'] === $_POST['item']) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
            header('Location: viewcart.php');
            exit();
        }
    }
}

// Update product
if (isset($_POST['update'])) {
    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['Productname'] === $_POST['item']) {
            $_SESSION['cart'][$key] = array(
                'Productname' => $_POST['PName'],
                'Productprice' => $_POST['PPrice'],
                'ProductQuantity' => $_POST['PQuantity']
            );
            header('Location: viewcart.php');
            exit();
        }
    }
}
}
else{
    header("Location:form/ulogin.php");
}
?>
