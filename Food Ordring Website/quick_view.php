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
   <title>Quick-View</title>

 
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


<div class="view-container">

      <?php 
            $pid = $_GET['pid'];
            $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
            $select_products->execute([$pid]);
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



                          

                           <img src="css and img/img/<?= $fetch_products['image']; ?>" alt="">
                           
                           <a href="category.php?category_id=<?= $fth['category_id'] ?>" class="cat"><?= $fth['name']; ?></a>
                         
                           <div class="name"><?= $fetch_products['name']; ?></div>
                       
                           <div class="flex">
                                    <div class="price"><span>₹</span><?= $fetch_products['price']; ?><span>/-</span></div>
                                    <input type="text" name="qty" class="qty" maxlength="2" value="1">
                             </div> 
                             <button class="fas btn" type="submit" name=""> Order Now </button>

                       </form>
                  <?php
               }
       
               
            }else{
             echo '  <h1 class="empyty" style="color:red">no products Found!</h1>';
            }
      ?>
     
</div>

</section>
<br>

   
  


<?php      
         include  'components/user_footer.php';

?>
<script src="./js/script.js"></script>


</body>

</html>

