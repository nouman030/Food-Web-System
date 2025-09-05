<?php
      include 'components/connect.php';
      session_start();

      if(isset($_SESSION['user_id'])){
         $user_id = $_SESSION['user_id'];
      }
      else{
         $user_id = '';
      }
      
      
      if(isset($_POST['submit'])){
         
        
         $email = $_POST['email'];
         $email = filter_var($email, FILTER_SANITIZE_STRING);
        
         $pass = $_POST['pass'];
         $pass = filter_var($pass, FILTER_SANITIZE_STRING);
        

         // 1 chack the email and pass exiteing or not...
         $select_user = $conn->prepare(" SELECT * FROM `users` WHERE email = ? and password = ? ");
         $select_user->execute([$email, $pass]);
         $row = $select_user->fetch(PDO::FETCH_ASSOC);
         
         if($select_user->rowCount() > 0){
             $_SESSION['user_id'] = $row['id'];
                      header('location:index.php');
         }
         else{
            $massage[] = "incorrect email or password!";
         }
      }

?>


<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Login</title>

  
   <!--bootstrap 5
   <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap-grid.min.css" />-->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css and img/style.css" />
</head>

<body>

         <?php 
         
         include  'components/user_header.php';

        

 
?>


<section class="form-container">

        <form action="" method="post">
           <h3>login now</h3>
           <input type="email" required maxlength="50" name="email" placeholder="enter your email" class="box" value = "<?php if(isset($_POST['email'])) echo $_POST['email']; ?>">
           <input type="password" required maxlength="20" name="pass" placeholder="enter your password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
           <button type="submit" class="btn" name="submit"> Submit </button><div style="width: 100%;"></div>
           <p>don't have an account? <a href="register.php">register now</a></p>
        </form>
     
     </section>


  



     <?php      
         include  'components/user_footer.php';

?><script src="./js/script.js"></script>


</body>

</html>

