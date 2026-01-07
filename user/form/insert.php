<?php
$con = mysqli_connect('localhost', 'root', '', 'ecommerce');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $Name     = $_POST['name'];
    $Email    = $_POST['email'];
    $Number   = $_POST['number'];
    $Password = $_POST['password'];

    // Check for duplicate email
    $Dup_Email = mysqli_query($con, "SELECT * FROM tbluser WHERE Email = '$Email'");
    $Dup_username = mysqli_query($con, "SELECT * FROM tbluser WHERE UserName = '$Name'");

    if (mysqli_num_rows($Dup_Email) > 0) {
        echo "
        <script>
        alert('Email already exists!');
        window.location.href = 'register.php';
        </script>";
        

    } else {
        $insert = mysqli_query($con, "INSERT INTO tbluser (`UserName`, `Email`, `Number`, `Password`) 
                                      VALUES ('$Name', '$Email', '$Number', '$Password')");
     echo "
        <script>
        alert(' Register successfully!');
        window.location.href = 'ulogin.php.php';
        </script>";
       
    }
}
     if (mysqli_num_rows($Dup_username) > 0) {
        echo "
        <script>
        alert(' this username  is already exists!');
        window.location.href = 'register.php';
        </script>";


        
}
?>
