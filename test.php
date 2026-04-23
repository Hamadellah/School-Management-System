<?php
session_start();
if (isset($_POST["signin"])) {
   $Fname=$_POST["first_name"];
   $Lname=$_POST["last_name"];
   $email=$_POST["email"];
   $password=$_POST["password"];
    echo"welcom";

   require_once"connection.php";
   require_once"function.php";

   if (emptyInputSignup($Fname,$email,$Lname,$password) !== false) {
    header("location:register.inc.php?error=imptyinput");
        
    exit();
   }
      if (invaliduid($Fname) !== false) {
    header("location:register.inc.php?error=invalideuid");
    exit();
   }
         if (invalidemail($email) !== false) {
    header("location:register.inc.php?error=invalidemail");
    exit();
   }
if(verfieremail($conn,$email) ) {
   header("Location:login.inc.php");
   exit();
}

if(createuser($conn,$Fname,$Lname,$email,$password)){
   $_SESSION["Fname"] = $Fname;
   $_SESSION["Lname"] = $Lname;
   header("Location:dashbord.php");
}; 
}elseif(isset($_POST["connection"])) {
    $email=$_POST["email"];
    $password=$_POST["password"];   
    require_once"function.php";
    login($conn,$email,$password);
    if(login($conn,$email,$password)){
      $user=login($conn,$email,$password);
      $_SESSION["Fname"] = $user["first_name"];
      $_SESSION["Lname"] = $user["last_name"];
       header("Location:dashbord.php");
    }else{
      header("Location:login.Inc.php?err=pass&email");
    }
    
}
else{

       header("location:register.inc.php");

}


