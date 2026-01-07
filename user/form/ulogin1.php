
<?php
   $Name = $_POST['name'];
   $Password = $_POST['password'];
   $Con = mysqli_connect('localhost','root','','ecommerce'); 
  
   $result = mysqli_query($Con,"SELECT * FROM `tbluser` WHERE 1");
   session_start();
   if(mysqli_num_rows($result)){
      $_SESSION['user'] = $Name;

       
    echo"
    <script>
       alert('login successfully');
       window.location.href='../index.php';
    </script>
    ";
   }
   else{
    echo"

    <script>
       alert('invalide email/username/password');
        window.location.href='ulogin.php';
    </script>
    ";
   }
?>