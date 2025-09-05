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
   <title>Home</title>

   

   
   <!--bootstrap 5
   <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap-grid.min.css" />-->

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css and img/style.css" />
</head>

<body>

         <?php      
         include  'components/user_header.php';

?>
       

  
<div class="home">
    
    <div class="home_right">
       <img class="banner-img" src="./css and img/img/main-b.jpg" alt=""
          srcset="" />
    </div>
    <div class="home_left">
       <h4>Order Online</h4>
       <h2>Delicious Food</h2>
       <p>This is very important for the customer, it will be followed by adipisicing elit. Do they never know whether it will come to fruition in time? For he is bound to refuse the option.</p>
       
       <a href="menu.php" class="btn">our menu</a><br />
    </div>
 </div>
<br>

<!-- category sectsion-->

<section class="category">
      <h1 class="title">food category</h1>
      <?php 
         $select_category = $conn->prepare('SELECT * FROM `category`');
         $select_category->execute();
        
         if ($select_category->rowCount() > 0) {
            while ($fetch_category = $select_category->fetch(PDO::FETCH_ASSOC)) {
               ?>
               <div class="box-container">

               <div class="box">
         <a href="category.php?category_id=<?= $fetch_category['category_id'] ?>" class="">
            <img src="css and img/icon/<?= $fetch_category['img'] ?>" alt="" />
            <h3><?= $fetch_category['name'] ?></h3>
         </a>
</div>

              <?php  }
        } else {
            echo "No categories found";
        }
      ?>
      


         <!--<a href="category.php?category=special" class="box col">
            <img src="./css and img/icon/dessert.png" alt="" />
            <h3>Special</h3>
         </a>-->

      </div>
   </section>
<br>


<!--products--->

<section class="products">

<h1 class="title">latest dishes</h1>

<div class="box-container">

      <?php 
            $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 6 ");
            //prepare is use to execute a sql querys statments...  
            $select_products->execute();
            
            if ($select_products->rowCount() > 0) {
               while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC))
               {
                  $select_cat = $conn->prepare('SELECT * FROM `category` WHERE category_id = ?');
                  $select_cat->execute([$fetch_products['category']]);
                  $fth =$select_cat->fetch(PDO::FETCH_ASSOC);
                  ?>
                        <form action="add-order.php?pid=<?= $fetch_products['id']; ?>" method="post" class="box">
                           <input type="hidden" name="pid" value="<?=$fetch_products['id'];?>">
                           
                           <input type="hidden" name="name" value="<?=$fetch_products['name'];?>">
                           
                           <input type="hidden" name="price" value="<?=$fetch_products['price'];?>">
                           
                           <input type="hidden" name="image" value="<?=$fetch_products['image'];?>">



                           <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="25" height="40" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-width="2" d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z"/>
  <path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
</svg>
</a>

                           
                           <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>">
                    
                           <img src="css and img/img/<?= $fetch_products['image']; ?>" alt="">
                           <a href="category.php?category_id=<?= $fth['category_id'] ?>" class="cat"><?= $fth['name']; ?></a>
                           <div class="name"><?= $fetch_products['name']; ?></div>
                       
                           <div class="flex">
                                    <div class="price"><span>₹</span><?= $fetch_products['price']; ?><span>/-</span></div>
                                     <input type="text" name="qty" class="qty" maxlength="2" value="1">
                             </div> 
                                
                             <button class="fas btn" type="submit" name="order_btn"> Order Now </button>
                       </form>
                       
                  <?php
               }
               
            }else{
             echo '  <h1 class="empyty" style="color:red">no products added yet!</h1>';
            }
      ?>
     
</div>
<div class="more-btn">
      <a href="menu.php" class="btn">veiw all</a>
   </div>
</section>
<br>



  

   
   

  


<section class="brand-logo">
<h4>Trusted by 70+ companies</h4>
   <div class="brands">
      
      <img src="./css and img/img/brands/b1.png" alt="" srcset="">
      <img src="./css and img/img/brands/b2.png" alt="" srcset="">
      <img src="./css and img/img/brands/b3.png" alt="" srcset="">
      <img src="./css and img/img/brands/b4.png" alt="" srcset="">
      <img src="./css and img/img/brands/b5.png" alt="" srcset="">
   </div>

   </section>

   <?php      
         include  'components/user_footer.php';

?>
<script src="./js/script.js"></script>
</body>

</html>

