<?php
session_start();
include('includes/config.php');
if(isset($_POST['login']))
{
$email=$_POST['email'];
$contact=$_POST['contact'];
$stmt=$mysqli->prepare("SELECT email,contactNo,password FROM userregistration WHERE (email=? && contactNo=?) ");
				$stmt->bind_param('ss',$email,$contact);
				$stmt->execute();
				$stmt -> bind_result($username,$email,$password);
				$rs=$stmt->fetch();
				if($rs)
				{
				$pwd=$password;				
				}

				else
				{
					echo "<script>alert('Invalid Email/Contact no or password');</script>";
				}
			}
				?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Forgot Password">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">

	<title>User Forgot Password</title>

	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center relative overflow-hidden">
	
	<!-- Background decoration -->
	<div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
		<div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-indigo-200/50 blur-[120px]"></div>
		<div class="absolute top-[60%] -right-[10%] w-[40%] h-[60%] rounded-full bg-purple-200/50 blur-[100px]"></div>
	</div>

	<div class="container mx-auto px-4 py-8 relative z-10">
		<div class="max-w-md mx-auto">
			
			<!-- Card -->
			<div class="bg-white rounded-2xl shadow-xl overflow-hidden glass-panel border border-white/40 backdrop-blur-xl">
				
				<div class="p-8 pb-6 text-center">
					<div class="mx-auto w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mb-4 shadow-sm">
						<i class="fa fa-unlock-alt text-2xl text-indigo-600"></i>
					</div>
					<h2 class="text-2xl font-bold text-slate-800 tracking-tight">Forgot Password?</h2>
					<p class="text-slate-500 mt-2 text-sm">Enter your registered email and contact number to retrieve your password.</p>
				</div>
				
				<div class="p-8 pt-2">
					<?php if(isset($_POST['login']) && isset($pwd)) { ?>
						<div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-center">
							<p class="text-sm text-green-800">Your Password is: <strong class="text-lg block mt-1"><?php echo $pwd;?></strong></p>
							<p class="text-xs text-green-600 mt-2"><i class="fa fa-info-circle mr-1"></i>Please change the password after login.</p>
						</div>
					<?php } ?>

					<form action="" method="post" class="space-y-6">
						<div class="relative group">
							<input type="email" name="email" id="email" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Email Address" required>
							<label for="email" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Email Address</label>
						</div>

						<div class="relative group">
							<input type="text" name="contact" id="contact" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Contact Number" required>
							<label for="contact" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Contact Number</label>
						</div>
						
						<button type="submit" name="login" class="w-full bg-indigo-600 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
							<i class="fa fa-key"></i> Retrieve Password
						</button>
					</form>
				</div>
				
				<div class="bg-slate-50 border-t border-slate-100 p-4 text-center">
					<a href="index.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors flex items-center justify-center gap-2">
						<i class="fa fa-arrow-left"></i> Back to Login
					</a>
				</div>
			</div>
			
		</div>
	</div>

	<script src="js/jquery.min.js"></script>
</body>
</html>