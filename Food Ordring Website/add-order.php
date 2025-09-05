<?php
      include 'components/connect.php';
      session_start();

      if(isset($_SESSION['user_id'])){
         $user_id = $_SESSION['user_id'];
     /*  header('location:orders.php');*/
      }
      else{
         $user_id = '';
         header('location:login.php');
      }
      
?>
<?php


          $pid = $_GET['pid'];
         $qty = $_POST['qty'];
       
         $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
                $select_profile->execute([$user_id]);   //find the user
                if($select_profile->rowCount() > 0){  // row must be > 0 
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);  //fatch row
                } //you got user_id
    


        
      
            $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
        $select_products->execute([$pid]);
        $fetch = $select_products->fetch(PDO::FETCH_ASSOC); // select selectd product

       

        $price = $fetch['price'];
        $qty = $_POST['qty'];
        $total_price = $price * $qty;
        $method = "online";
                    $address = $fetch_profile['address'];
                    $address = filter_var($address, FILTER_SANITIZE_STRING);
                    if($address == ''){
                  echo '<h1 class="title"> please add your address!</h1>';
               }else{
                  
                     $name = $fetch['name'];
                    $email =$fetch_profile['email'];
                    $email = filter_var($email, FILTER_SANITIZE_STRING);
                    $number = $fetch_profile['number'];
                    $number = filter_var($number, FILTER_SANITIZE_STRING);
                            
                       $paymet_stetes= "pending"; 
                  
                  $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address,total_products, total_price,payment_status) VALUES(?,?,?,?,?,?,?,?,?)");
                  $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $qty, $total_price,$paymet_stetes]);
         
                 
                  header('location:orders.php');
                  $message[] = 'order placed successfully!';
               }
               
            
           /* date *
               name *
               email *
               number *
               address * 
               method * 
               total pro * qty* 
               total price *
            */
      ?>
      