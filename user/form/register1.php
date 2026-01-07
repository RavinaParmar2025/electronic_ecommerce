<?php
if(isset($_POST['mobile'])){
    $mobile = $_POST['mobile'];

    // Check 10 digits only
    if(preg_match("/^[0-9]{10}$/", $mobile)){
        echo "✔ Valid Mobile Number: " . $mobile;
    } else {
        echo "❌ Invalid Mobile Number. Please enter 10 digit number.";
    }
}
?>
