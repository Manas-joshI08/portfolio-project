<?php
include 'config.inc.php';
if(isset($_POST['token']) && isset($_POST['password'])){
    $token=$_POST['token'];
    $password=password_hash($_POST['password'],password_default);
    $result=$conn->query("select * from users where resert_token='$token' and reset_expires > now()");
    if($result->num_rows>0){
        $conn->query("update user set password='$password',reset_token=null,reset_expires=null where reset_token='$token'");
        echo "your password has been reset successfully.";
        else{
            echo "invaild or expired reset link.";
        }
    }
}
