<?php 
    if(isset($massage)){
        foreach($massage as $massage){
            echo '
          <div class="massage">
                <span>'.$massage.'</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
            </div>
            ';
        }
    }
?>


<header class="header">
      <section class="flex">
         <a href="index.php" class="logo">
            <img src="./css and img/icon/Good-food-logo-design-on-transparent-background-PNG.png" alt=""
               srcset="" />RoxOn-Grill</a>

         <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="menu.php">Menu</a>
            <a href="orders.php">Orders</a>
            <a href="contact.php">Contact</a>
         </nav>

         <div class="icons">
            
            <a href="search.php" class="sh"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="30" height="35 " fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
</svg>
</a>
       
            <div id="user-btn" class="fas"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" viewBox="0 0 24 24">
  <path fill-rule="evenodd" d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z" clip-rule="evenodd"/>
</svg>
</div>
           <div id="menu-btn" class="bar"><svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M20 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6h-2m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4m16 6H10m0 0a2 2 0 1 0-4 0m4 0a2 2 0 1 1-4 0m0 0H4"/>
</svg>
  </div>

         <div class="profile">
            <?php 
                $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                $select_profile->execute([$user_id]);   //find the user
                if($select_profile->rowCount() > 0){  // row must be > 0 
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);  //fatch row
                
            ?>
            <p class="name"><?= $fetch_profile['name']; ?></p>
            <div class="flex">
               <a href="profile.php" class="btn">profile</a>
               <a href="components/user_logout.php" onclick="return confirm('logout from this wabsite?')" class="delete-btn">logout</a>
            </div>
         <!-- <p class="account">
                 <a href="login.php">login</a> or
                 <a href="register.php">register</a>
              </p>-->
            <?php 
            }
            else{ // if user_id not here or not logined 
                ?>
                <p class="name">Log-in now </p>
                <div class="flex">
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="delete-btn">Register</a></div>
            <?php
            }

            ?>

           
         </div>
      </section>
   </header>


