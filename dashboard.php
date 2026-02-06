<?php
session_start();
require 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: index.php");

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=:id");
$stmt->execute(['id'=>$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$tasks = $conn->query("SELECT * FROM tasks")->fetchAll(PDO::FETCH_ASSOC);
$video = $conn->query("SELECT * FROM daily_video ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$today = date('Y-m-d');
?>
<h2>مرحبا <?php echo $user['username']; ?></h2>
<p>رصيدك: <?php echo $user['points']; ?> نقاط</p>

<h3>المهام اليومية</h3>
<ul>
<?php foreach($tasks as $task): ?>
<li><?php echo $task['title']; ?> - نقاط: <?php echo $task['points']; ?>
<form method="POST" action="tasks.php">
<input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
<button>تنفيذ</button>
</form></li>
<?php endforeach; ?>
</ul>

<h3>فيديو اليوم</h3>
<?php
if($user['last_video'] != $today){
    echo "<p>فيديو اليوم متاح عبر الشبكة → شاهد واكسب نقاطك</p>";
}else{
    echo "<p>لقد شاهدت فيديو اليوم بالفعل</p>";
}
?>
<p><a href="withdraw.php">طلب سحب النقاط</a></p>
<p><a href="logout.php">تسجيل خروج</a></p>

<footer style="position: fixed; bottom:0; width:100%; text-align:center; background:#f2f2f2; padding:10px;">
  إعلانك هنا
</footer>
