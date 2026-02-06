<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: index.php");

$user_id = $_SESSION['user_id'];
if(isset($_POST['amount'])){
    $amount = $_POST['amount'];
    $stmt = $conn->prepare("SELECT points FROM users WHERE id=:uid");
    $stmt->execute(['uid'=>$user_id]);
    $points = $stmt->fetchColumn();

    if($points >= $amount){
        $conn->prepare("INSERT INTO withdrawals (user_id,amount) VALUES (:uid,:amt)")
             ->execute(['uid'=>$user_id,'amt'=>$amount]);

        $conn->prepare("UPDATE users SET points=points-:amt WHERE id=:uid")
             ->execute(['amt'=>$amount,'uid'=>$user_id]);
        echo "تم طلب السحب بنجاح";
    }else{
        echo "رصيدك غير كافي";
    }
}
?>
<form method="POST">
<input type="number" name="amount" placeholder="المبلغ">
<button>طلب سحب</button>
</form>
<a href="dashboard.php">عودة للوحة التحكم</a>
