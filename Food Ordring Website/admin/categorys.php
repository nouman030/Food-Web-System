<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
};
if(isset($_POST['add_product'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);


   

   
   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = '../css and img/icon/'.$image;

   $select_catgory = $conn->prepare("SELECT * FROM `category` WHERE name = ?");
   $select_catgory->execute([$name]);

   if($select_catgory->rowCount() > 0){
      $message[] = 'product name already exists!';
   }else{
      if($image_size > 2000000){
         $message[] = 'image size is too large';
      }else{
         move_uploaded_file($image_tmp_name, $image_folder);

         $insertcatgory = $conn->prepare("INSERT INTO `category`(name, img) VALUES(?,?)");
         $insertcatgory->execute([$name, $image]);

         $message[] = 'new product added!';
      }

   }

}

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_product_image = $conn->prepare("SELECT * FROM `category` WHERE category_id = ?");
   $delete_product_image->execute([$delete_id]);
   $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
   unlink('../css and img/img/'.$fetch_delete_image['image']);
   $delete_product = $conn->prepare("DELETE FROM `category` WHERE category_id = ?");
   $delete_product->execute([$delete_id]);
   header('location:categorys.php');

}
?>

<?php ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>categorys</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="../css and img/admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php' ?>


<section class="add-products">

   <form action="" method="POST" enctype="multipart/form-data">
      <h3>add category</h3>
      <input type="text" required placeholder="enter category name" name="name" maxlength="100" class="box">
     
      <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp" required>
      <input type="submit" value="add product" name="add_product" class="btn">
   </form>

</section>


<section class="show-products" style="padding-top: 0;">

   <div class="box-container">

   <?php
      $show_category = $conn->prepare("SELECT * FROM `category`");
      $show_category->execute();
      if($show_category->rowCount() > 0){
       while($fetch_cato = $show_category->fetch(PDO::FETCH_ASSOC)){  
           
   ?>
   <div class="box">
      <img src="../css and img/icon/<?= $fetch_cato['img']; ?>" alt="">
     
      <div class="name"><?= $fetch_cato['name']; ?></div>
      <div class="flex-btn">
         <a href="categorys.php?delete=<?= $fetch_cato['category_id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>
      </div>
   </div>
   <?php
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
   ?>

   </div>

</section>


<script src="../js/admin_script.js"></script>

</body>
</html>