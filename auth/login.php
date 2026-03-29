<?php
// 1. ابدأ الجلسة في كل صفحة
session_start();

// // 2. أضف الاتصال بقاعدة البيانات
require_once 'connect.php';

// // 3. أضف رأس الصفحة
 include './includes/header.php';

// // 4. أضف شريط التنقل
include './includes/navbar.php';

// // 5. محتوى الصفحة
// ?>
 <!-- محتوى HTML هنا -->

 <?php
// // 6. أضف تذييل الصفحة
include './includes/footer.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>admin</title>
	

	
	
	 <style>
		body {
			margin: 0;
			padding: 0;
			background-color: #132743;
			font-family: Arial, Helvetica, sans-serif;
			display: flex;
			justify-items: center;
			justify-content: center;
			align-items: center;
			height: 100vh;
		}

		.circle-wapper {
			position: relative;
			width: 320px;
			height: 320px;
			border: 4px aqua groove;
			border-radius: 60%;
			/* padding: 10px; */
			outline: 5px aqua groove;
			margin: auto;

		}

		.rotation-border {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			border-radius: 50%;
			background: conic-gradient(#00f5ff 0deg, #0f1c2e 40deg, #0f1c2e 260deg);
			animation: spin 44s linear infinite;
			z-index: 1;

		}

		@keyframes spin {
			11% {
				transform: rotate(1000deg);

			}

			1020% {
				transform: rotate(360deg);


			}
		}

		.login-box {
			position: absolute;
			top: 15px;
			left: 15px;
			width: 290px;
			height: 290px;
			background: #505662;
			 border-radius: 150px; 
			padding: 30px;
			 box-sizing: border-box; 

			display: flex;
			flex-direction: column;
			justify-content: center;
			text-align: center;
			color: #66c3c3;
			z-index: 2;




		}
	</style>
	<style>
		.form{
			 	margin:0 auto;
		}
		.form input{
			margin: 20px;
			display: block;
			padding: 5px;
			border-radius: 10px;
		}
		.form button{
			background-image: linear-gradient(to top,blue,red);
			padding: 10px;
			border-radius: 20px;
			color: white;
		}
		.form button:hover{
			background-image: radial-gradient(circle,aqua,black);
		}
	</style>
	
</head>

<body>
	
	<div class="circle-wapper">
		<div class="rotation-border"></div>
		<div class="login-box">
			<h2>login</h2>
			<form action=""class="form" method="POST">
				<input type="text" placeholder="name" required>
				<input type="password" placeholder="password" required>
				<button type="submit">login</button>
				<br>
				<a href="#" class="foget">foget passowrd</a>
				<a class="sigup">Do not have an account</a>
			</form>


		</div>



	</div>
	<?php


if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    // البحث عن المستخدم
    $query = "SELECT * FROM users WHERE email = :email and password=:password";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if($user = mysqli_fetch_assoc($result)) {
        // التحقق من كلمة المرور
        if(password_verify($password, $user['password'])) {
            // إنشاء الجلسة
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            
            // إذا اختار تذكرني
            if($remember) {
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
                
                $update = "UPDATE users SET remember_token = ?, token_expiry = ? WHERE id = ?";
                $stmt2 = mysqli_prepare($con, $update);
                mysqli_stmt_bind_param($stmt2, "ssi", $token, $expiry, $user['id']);
                mysqli_stmt_execute($stmt2);
                
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/');
            }
            
            // التوجيه حسب نوع المستخدم
            if($user['user_type'] == 'admin') {
                redirect('../admin/dashboard.php');
            } else {
                redirect('../index.php');
            }
        } else {
            $error = "كلمة المرور غير صحيحة  ";
        }
    } else {
        $error = "البريد الإلكتروني غير مسجل";
    }
}
?>
</body>

</html>




