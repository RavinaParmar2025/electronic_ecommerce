
<?php
   $con = mysqli_connect('localhost','root','','ecommerce'); 
   $A_Username = $_POST['Username'];
   $A_Password = $_POST['Userpassword'];
   $result = mysqli_query($con,"SELECT * FROM `admin` WHERE Username='$A_Username' AND Userpassword='$A_Password'");
   session_start();
   if(mysqli_num_rows($result)){

        $_SESSION['ravina'] = $A_Username;

    echo"
    <script>
       alert('login successfully');
       window.location.href='../mystore.php';
    </script>
    ";
   }
   else{
    echo"

    <script>
       alert('invalide username/password');
        window.location.href='login.php';
    </script>
    ";
   }
?>