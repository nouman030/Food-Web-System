

let navbar = document.querySelector('.header .flex .navbar');
let profile = document.querySelector('.header .flex .profile');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   profile.classList.remove('active');
}

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
}

window.onscroll = () =>{
   profile.classList.remove('active');
   navbar.classList.remove('active');
}
/*
function loader(){
   document.querySelector('.loader').style.display = 'none';
}

function fadeOut(){
   setInterval(loader, 2000);
}

window.onload = fadeOut;
*/


document.querySelectorAll('input[type="number"]').forEach(numberInput => {
   numberInput.oninput = () =>{
      if(numberInput.value.length > numberInput.maxLength) numberInput.value = numberInput.value.slice(0, numberInput.maxLength);
   };
});

/*
function validateForm() {
   var email = document.forms["myForm"]["email"].value;
   var password = document.forms["myForm"]["password"].value;
   var mobile = document.forms["myForm"]["number"].value;

   // Regular expressions for validation
   var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
   var mobileRegex = /^\d{10}$/;

   // Validation checks
   if (email === "" || !emailRegex.test(email)) {
       alert("Please enter a valid email address");
       return false;
   }
   if (password === "") {
       alert("Please enter a password");
       return false;
   }
   if (mobile === "" || !mobileRegex.test(mobile)) {
       alert("Please enter a 10-digit mobile number");
       return false;
   }

   return true; // Form submission allowed
}
*/

