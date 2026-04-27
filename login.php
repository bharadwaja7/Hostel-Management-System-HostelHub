<?php
session_start();
include('includes/config.php');
if(isset($_POST['login']))
{
$email=$_POST['email'];
$password=$_POST['password'];
$stmt=$mysqli->prepare("SELECT email,password,id FROM userregistration WHERE email=? and password=? ");
				$stmt->bind_param('ss',$email,$password);
				$stmt->execute();
				$stmt -> bind_result($email,$password,$id);
				$rs=$stmt->fetch();
				$stmt->close();
				$_SESSION['id']=$id;
				$_SESSION['login']=$email;
				$uip=$_SERVER['REMOTE_ADDR'];
				$ldate=date('d/m/Y h:i:s', time());
				if($rs)
				{
             $uid=$_SESSION['id'];
             $uemail=$_SESSION['login'];
$ip=$_SERVER['REMOTE_ADDR'];
$geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip;
$addrDetailsArr = unserialize(file_get_contents($geopluginURL));
$city = $addrDetailsArr['geoplugin_city'];
$country = $addrDetailsArr['geoplugin_countryName'];
$log="insert into userLog(userId,userEmail,userIp,city,country) values('$uid','$uemail','$ip','$city','$country')";
$mysqli->query($log);
if($log)
{
header("location:dashboard.php");
				}
}
				else
				{
					echo "<script>alert('Invalid Username/Email or password');</script>";
				}
			}
				?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Hostel Management System Login">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Student Hostel Registration | Login</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript">
	function valid()
	{
	if(document.registration.password.value!= document.registration.cpassword.value)
	{
	alert("Password and Re-Type Password Field do not match  !!");
	document.registration.cpassword.focus();
	return false;
	}
	return true;
	}
	</script>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">
	<?php include('includes/header.php');?>
	
	<div class="ts-main-content flex-1 flex">
		<?php include('includes/sidebar.php');?>
		
		<div class="content-wrapper w-full lg:ml-64 pt-16 transition-all duration-300">
			<div class="container mx-auto px-4 py-12 flex justify-center items-center min-h-[calc(100vh-4rem)]">
				<div class="w-full max-w-md">
					
					<!-- Login Card -->
					<div class="bg-white rounded-2xl shadow-xl overflow-hidden glass-panel">
						<div class="bg-indigo-600 px-6 py-8 text-center">
							<div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/20 mb-4 text-white">
								<i class="fa fa-user text-3xl"></i>
							</div>
							<h2 class="text-2xl font-bold text-white tracking-wide">User Login</h2>
							<p class="text-indigo-100 mt-2">Login to your student account</p>
						</div>
						
						<div class="p-8">
							<form action="" method="post" class="space-y-6">
								<div class="relative group">
									<input type="email" name="email" id="email" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Email" required>
									<label for="email" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Email</label>
								</div>

								<div class="relative group">
									<input type="password" name="password" id="password" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Password" required>
									<label for="password" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Password</label>
								</div>
								
								<button type="submit" name="login" class="w-full bg-indigo-600 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all transform hover:-translate-y-0.5">
									Login
								</button>
							</form>
							
							<div class="mt-6 flex items-center justify-between text-sm">
								<a href="forgot-password.php" class="text-indigo-600 hover:text-indigo-800 font-medium transition-colors">Forgot password?</a>
								<a href="registration.php" class="text-slate-500 hover:text-slate-700 transition-colors">Create account</a>
							</div>
						</div>
					</div>
					
				</div>
			</div>
		</div>
	</div>
	
	<script>
		// Mobile menu toggle
		document.querySelector('.menu-btn').addEventListener('click', function() {
			document.querySelector('.ts-sidebar').classList.toggle('-translate-x-full');
		});
	</script>
</body>
</html>