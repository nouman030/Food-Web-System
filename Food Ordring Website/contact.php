<?php
      include 'components/connect.php';
      session_start();

      if(isset($_SESSION['user_id'])){
         $user_id = $_SESSION['user_id'];
      }
      else{
         $user_id = '';
      }
      
?>


<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Contact</title>
   <!--bootstrap 5
   <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap-grid.min.css" />-->

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css and img/style.css" />
</head>

<body>

         <?php 
         
         include  'components/user_header.php';

        

 
?>

  

<div class="ho1">
   <div class="ho1_right">
      <img src="./css and img/img/testimonial-img.png" alt="">
   </div>
   <div class="ho1_left hoo">
   <form action="" method="post" class="contact-box">
      <h1 class="title">Contact</h1>
      <input type="text" name="name" id="name" placeholder="Enter Name" required>
      <input type="email" name="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" placeholder="Enter Email" required>
      <textarea name="msg" id="msg"></textarea>
      <button type="submit" class="btn submit">Submit</button>
   </form>
</div>

    </div>



  



    <?php      
         include  'components/user_footer.php';

?>
<script src="./js/script.js"></script>


</body>

</html>

