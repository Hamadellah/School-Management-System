<?php
$conn = new PDO("mysql:host=localhost;dbname=school_db","root","123456");
function emptyInputSignup($Fname,$email,$Lname,$password){
    $result=0;
    if(empty($Fname) || empty($email) || empty($Lname)  || empty($password)){
        $result=true;
    }else{
        $result=false;
    }
    return $result;
}
function invaliduid($Fname){
    $result=0;
    if(!preg_match("/^[a-zA-Z0-9]*$/",$Fname)){
        $result=true;
    }else{
        $result=false;
    }
    return $result;
}
function invalidemail($email){
    $result=0;
    if(!filter_var(trim($email),FILTER_VALIDATE_EMAIL)){   
        $result=true;
    }else{
        $result=false;
    }
    return $result;
}

function UserNameexiste($conn,$Fname,$email){
$sql= "SELECT * FROM users WHERE Name=? OR email=?;";

}
function createuser($conn,$Fname,$Lname,$email,$password){
try {
    $sql= "insert into users (first_name,last_name,email,password,role_id) value (?,?,?,?,?)";
    $stm= $conn->prepare($sql);
    $stm->execute([$Fname,$Lname,$email,$password,3]);
    header("Location:dashbord.php");
} catch (PDOException $e) {
    echo $e->getMessage();
}
}
function login($conn,$email,$password){
    try {
    $sql="SELECT * FROM users WHERE users.email = ? and users.password=?";
    $smt=$conn->prepare($sql);
    $smt->execute([$email,$password]);
    $user=$smt->fetch(PDO::FETCH_ASSOC);
    if($user){
        return true;
    }else{
        return false;
    }
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}
function verfieremail($conn,$email){
    try {
    
        $sql="select * from users where users.email=?";
        $stm = $conn->prepare($sql);
        $stm->execute([$email]);
        $user=$stm->fetch();
        if($user){
            return true;
        }else{
            return false;
        }
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


