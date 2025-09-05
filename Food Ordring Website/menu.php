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
   <title>Menu</title>

  
   <!--bootstrap 5
   <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap-grid.min.css" />-->

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css and img/style.css" />
</head>

<body>

         <?php 
         
         include  'components/user_header.php';

        

 
?>

  


 
<section class="products">

<h1 class="title">latest Menu</h1>

<div class="box-container">

      <?php 
            $select_products = $conn->prepare("SELECT * FROM `products` ");
            //prepare is use to execute a sql querys statments...  
            $select_products->execute();
            
            if ($select_products->rowCount() > 0) {
               while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC))
               {
                  $select_cat = $conn->prepare('SELECT * FROM `category` WHERE category_id = ?');
                  $select_cat->execute([$fetch_products['category']]);
                  $fth =$select_cat->fetch(PDO::FETCH_ASSOC);
                  ?>
                        <form action="add-order.php?pid=<?= $fetch_products['id']; ?>" method="post" class="box" id="form">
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


   
</section>
<br>

   

  



<?php      
         include  'components/user_footer.php';

?>
<script src="./js/script.js"></script>

<script src="./js/jquery-3.5.1.js"></script>
</body>

</html>

