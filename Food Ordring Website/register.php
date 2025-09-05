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
         
         $name = $_POST['name'];
         $name = filter_var($name, FILTER_SANITIZE_STRING);
         $email = $_POST['email'];
         $email = filter_var($email, FILTER_SANITIZE_STRING);
         $number = $_POST['number'];
         $number = filter_var($number, FILTER_SANITIZE_STRING);
         $pass = $_POST['pass'];
         $pass = filter_var($pass, FILTER_SANITIZE_STRING);
         $cpass = $_POST['cpass'];
         $cpass = filter_var($cpass, FILTER_SANITIZE_STRING); // Sanitizeing the string


        
         // Regular expressions for validation
        
         
         // 1 chack the email and pass exiteing or not...
         $select_user = $conn->prepare(" SELECT * FROM `users` WHERE email = ? or number = ? ");
         $select_user->execute([$email, $number]);
        /* $row = $select_user->fetch(PDO::FETCH_ASSOC);*/
         
         if($select_user->rowCount() > 0){
            $massage[] = "email or number is alrady taken!";
            
         }
         
         else{
            if($pass != $cpass){
                 $massage[] = "confirm password not matched!";
            }else{

               $insert_user= $conn->prepare(" INSERT INTO `users` (name , email , number , password) VALUES(?,?,?,?)");
               $insert_user->execute([$name,$email,$number,$cpass]); // registerd 
                  
               
         
                  $confrim_user = $conn->prepare(" SELECT * FROM `users` WHERE email = ? AND password = ? ");
                  $confrim_user->execute([$email , $pass]);
                  $row = $confrim_user->fetch(PDO::FETCH_ASSOC);
                  if( $confrim_user->rowCount() > 0) {
                     $_SESSION['user_id'] = $row['id'];
                      header('location:index.php');
                     $massage[] = ' Registered Successful';
                  }
            }
         }
      }

?>


<!DOCTYPE html>
<html lang="en" ng-app="myApp">

<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Register</title>

  
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
   <!--bootstrap 5
   <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap-grid.min.css" />-->

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css and img/style.css" />
   <style>
    
    .error-message {
      color: red;
    }
  </style>
</head>

<body ng-controller="FormController">

         <?php 
         
         include  'components/user_header.php';

        

 
?>

  
     
<section class="form-container">

   <form action="" method="post" name="userForm" novalidate>
      <h3>register now</h3>
      <input type="text" required maxlength="20" name="name"  ng-model="user.name" placeholder="enter your name" class="box" value = "<?php if(isset($_POST['name'])) echo $_POST['name']; ?>">
      <span class="error-message" ng-show="userForm.name.$dirty && userForm.name.$invalid">
        <span ng-show="userForm.name.$error.required">user Name is required.</span>
      </span>
     
      <input type="email" required maxlength="50" name="email" ng-model="user.email" placeholder="enter your email"  class="box" value = "<?php if(isset($_POST['email'])) echo $_POST['email']; ?>">
      <span class="error-message" ng-show="userForm.email.$dirty && userForm.email.$invalid">
        <span ng-show="userForm.email.$error.required">Email Address is required.</span>
        <span ng-show="userForm.email.$error.email">Invalid email address.</span>
      </span>
      
      
      <input type="text" min="0" max="9999999999" ng-model="user.number" ng-pattern="/^[0-9]{10}$/" onkeypress="if(this.value.length == 10) return false;" placeholder="enter your number" required class="box" name="number" value = "<?php if(isset($_POST['number'])) echo $_POST['number']; ?>">
      <span class="error-message" ng-show="userForm. number.$dirty && userForm. number.$invalid">
        <span ng-show="userForm. number.$error.required"> number No is required.</span>
        <span ng-show="userForm. number.$error.pattern"> number No must be exactly 10 digits.</span>
      </span>


     
      <input type="password" required maxlength="20" name="pass" ng-model="user.pass" ng-pattern="/^[0-9a-zA-Z@#]{8,}$/" placeholder="enter your password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <span class="error-message" ng-show="userForm. pass.$dirty && userForm. pass.$invalid">
        <span ng-show="userForm. pass.$error.required"> Password is required.</span>
        <span ng-show="userForm. pass.$error.pattern"> Password must be atlast 8 charters/letters . </span>
      </span>
   
   
      <input type="password" required maxlength="20" name="cpass" ng-model="user.cpass" ng-pattern="user.pass" placeholder="confirm your password" class="box" oninput="this.value = this.value.replace(/\s/g, '')">
      <span class="error-message" ng-show="userForm. cpass.$dirty && userForm. cpass.$invalid">
        <span ng-show="userForm. cpass.$error.required"> Confirm Password is required.</span>
        <span ng-show="userForm. cpass.$error.pattern"> Passwords must match. </span>
      </span>
      
      <div>
      <button type="submit" class="btn" name="submit" ng-disabled="userForm.$invalid">regisetr now </button>
      <p>already have an account? <a href="login.php">login now</a></p></div>
   </form>

</section>





<?php      
         include  'components/user_footer.php';

?>

<script src="./js/script.js"></script>

<script>
    angular.module('myApp', [])
      .controller('FormController', function($scope) {
        $scope.user = {}; // Initialize user object
      });
</script>
</body>

</html>

