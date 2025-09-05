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
   <title>About</title>

 
   <!--bootstrap 5
   <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap-grid.min.css" />-->

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css and img/style.css" />
</head>

<body>

         <?php 
         
         include  'components/user_header.php';

        

 
?>

  


   
<div class="about">

<h1>About Us</h1>
<h2 class="title">  Discover our
restaurant story</h2> 
<p class="das">_____________________________________</p>
<div class="about-box"> <p class="info">
Welcome to Rox-On Grill, your ultimate destination for all things delicious! Our passion for food drives us to bring you the best recipes, cooking tips, and culinary inspiration from around the world. Whether you're a seasoned chef or just starting out in the kitchen, we have something for everyone.
</p>
<video autoplay loop muted>
    <source src="./css and img/img/video.mp4    " >
</video>
</div> 


<div class="ho1">
<div class="ho1_right">
<img src="./css and img/img/pizza.png" alt="" srcset="">
</div>
<div class="ho1_left">
    <h1 class="title">Chicken Pepperoni</h1>
    <p class="about-box"><p>
      Our Chicken Pepperoni Pizza is perfect for any occasion, whether you’re enjoying a family dinner, hosting a gathering, or simply craving a delicious pizza. The combination of textures and flavors in every bite will leave you coming back for more. Order now and experience the exceptional taste of our Chicken Pepperoni Pizza, crafted with care and passion just for you.
    </p>
</div>
</div>
<div class="ho1">
<div class="ho1_left">
    <h1 class="title">SUSHI DISH</h1>
   <p>Our sushi dishes are not just meals; they are an experience. The delicate balance of flavors, the freshness of the ingredients, and the artistry in presentation make dining with us a memorable journey into the world of Japanese cuisine. Discover the exquisite taste and elegance of our sushi offerings at Rox-On Grill. Order now and embark on a culinary adventure that will tantalize your taste buds..
      
   </p> </div>
<div class="ho1_right">
<img src="./css and img/img/sushi.png" alt="" srcset="">
</div>
</div>


</div>





   
   

  

<?php      
         include  'components/user_footer.php';

?>


<script src="./js/script.js"></script>


</body>

</html>

