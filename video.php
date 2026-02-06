<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: index.php");

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

$stmt = $conn->prepare("SELECT last_video FROM users WHERE id=:uid");
$stmt->execute(['uid'=>$user_id]);
$last = $stmt->fetchColumn();

if($last != $today){
    $points = 10;
    $conn->prepare("UPDATE users SET points=points+:pts, last_video=:today WHERE id=:uid")
         ->execute(['pts'=>$points,'today'=>$today,'uid'=>$user_id]);
    echo "شاهدت الفيديو اليوم +$points نقاط";
}else{
    echo "لقد شاهدت الفيديو اليوم بالفعل";
}
?>
<a href="dashboard.php">عودة للوحة التحكم</a>
