<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: index.php");

if(isset($_POST['task_id'])){
    $user_id = $_SESSION['user_id'];
    $task_id = $_POST['task_id'];

    $stmt = $conn->prepare("SELECT * FROM user_tasks WHERE user_id=:uid AND task_id=:tid");
    $stmt->execute(['uid'=>$user_id,'tid'=>$task_id]);
    if($stmt->rowCount() == 0){
        $conn->prepare("INSERT INTO user_tasks (user_id,task_id) VALUES (:uid,:tid)")
             ->execute(['uid'=>$user_id,'tid'=>$task_id]);

        $points = $conn->query("SELECT points FROM tasks WHERE id=$task_id")->fetchColumn();
        $conn->prepare("UPDATE users SET points=points+:pts WHERE id=:uid")
             ->execute(['pts'=>$points,'uid'=>$user_id]);

        echo "تم تنفيذ المهمة بنجاح +$points نقاط";
    }else{
        echo "لقد أكملت هذه المهمة مسبقاً";
    }
}
?>
<a href="dashboard.php">عودة للوحة التحكم</a>
