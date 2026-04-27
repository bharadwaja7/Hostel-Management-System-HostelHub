<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();

?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="User Dashboard">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	
	<title>DashBoard | Hostel Management</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
</head>

<body class="bg-slate-50 min-h-screen flex flex-col">
	<?php include("includes/header.php");?>

	<div class="ts-main-content flex-1 flex">
		<?php include("includes/sidebar.php");?>
		
		<div class="content-wrapper w-full lg:ml-64 pt-16 transition-all duration-300">
			<div class="container mx-auto px-4 py-8">

				<div class="flex items-center justify-between mb-8">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Dashboard</h2>
						<p class="text-slate-500 mt-1">Welcome back, Student!</p>
					</div>
				</div>
				
				<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
					
					<!-- My Profile Widget -->
					<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden group hover:shadow-md transition-all">
						<div class="p-6 bg-gradient-to-br from-indigo-500 to-indigo-600 relative overflow-hidden">
							<!-- Decorative circle -->
							<div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
							
							<div class="flex justify-between items-center relative z-10">
								<div>
									<h3 class="text-indigo-50 font-medium text-sm tracking-wider uppercase mb-1">Account</h3>
									<div class="text-white text-3xl font-bold">My Profile</div>
								</div>
								<div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center text-white backdrop-blur-sm">
									<i class="fa fa-user text-2xl"></i>
								</div>
							</div>
						</div>
						<a href="my-profile.php" class="block bg-white px-6 py-4 flex items-center justify-between text-indigo-600 hover:bg-indigo-50 transition-colors">
							<span class="font-medium text-sm">View Full Details</span>
							<i class="fa fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
						</a>
					</div>

					<!-- My Room Widget -->
					<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden group hover:shadow-md transition-all">
						<div class="p-6 bg-gradient-to-br from-emerald-500 to-teal-600 relative overflow-hidden">
							<!-- Decorative circle -->
							<div class="absolute -right-4 -top-4 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
							
							<div class="flex justify-between items-center relative z-10">
								<div>
									<h3 class="text-emerald-50 font-medium text-sm tracking-wider uppercase mb-1">Allocation</h3>
									<div class="text-white text-3xl font-bold">My Room</div>
								</div>
								<div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center text-white backdrop-blur-sm">
									<i class="fa fa-bed text-2xl"></i>
								</div>
							</div>
						</div>
						<a href="room-details.php" class="block bg-white px-6 py-4 flex items-center justify-between text-emerald-600 hover:bg-emerald-50 transition-colors">
							<span class="font-medium text-sm">See Room Details</span>
							<i class="fa fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
						</a>
					</div>
					
					<!-- Quick Actions -->
					<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
						<h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Quick Actions</h3>
						<div class="space-y-3">
							<a href="book-hostel.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all text-slate-700">
								<div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
									<i class="fa fa-plus"></i>
								</div>
								<span class="font-medium">Book a Hostel</span>
							</a>
							<a href="register-complaint.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all text-slate-700">
								<div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
									<i class="fa fa-exclamation-circle"></i>
								</div>
								<span class="font-medium">Register Complaint</span>
							</a>
						</div>
					</div>

				</div>

			</div>
		</div>
	</div>

	<script src="js/jquery.min.js"></script>
	<script>
		// Mobile menu toggle
		document.querySelector('.menu-btn').addEventListener('click', function() {
			document.querySelector('.ts-sidebar').classList.toggle('-translate-x-full');
		});
	</script>
</body>
</html>