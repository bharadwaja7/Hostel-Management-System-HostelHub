<?php
session_start();
include('includes/config.php');
if(isset($_POST['submit']))
{
$regno=$_POST['regno'];
$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
$gender=$_POST['gender'];
$contactno=$_POST['contact'];
$emailid=$_POST['email'];
$password=$_POST['password'];
	$result ="SELECT count(*) FROM userRegistration WHERE email=? || regNo=?";
		$stmt = $mysqli->prepare($result);
		$stmt->bind_param('ss',$email,$regno);
		$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();
if($count>0)
{
echo"<script>alert('Registration number or email id already registered.');</script>";
}else{

$query="insert into  userRegistration(regNo,firstName,middleName,lastName,gender,contactNo,email,password) values(?,?,?,?,?,?,?,?)";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('sssssiss',$regno,$fname,$mname,$lname,$gender,$contactno,$emailid,$password);
$stmt->execute();
echo"<script>alert('Student Succssfully register');</script>";
}
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Hostel Management System Registration">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>User Registration</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
	
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript">
		function valid() {
			if(document.registration.password.value != document.registration.cpassword.value) {
				alert("Password and Re-Type Password Field do not match!!");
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
			<div class="container mx-auto px-4 py-8">
				
				<div class="flex items-center justify-between mb-8">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Student Registration</h2>
						<p class="text-slate-500 mt-1">Create a new student account to book hostels.</p>
					</div>
				</div>

				<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden glass-panel max-w-4xl">
					<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center gap-3">
						<i class="fa fa-user-plus text-indigo-600 text-xl"></i>
						<h3 class="text-lg font-semibold text-indigo-900">Personal Information</h3>
					</div>
					
					<div class="p-6 sm:p-8">
						<form method="post" action="" name="registration" onSubmit="return valid();" class="space-y-6">
							
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
								
								<div class="relative group">
									<input type="text" name="regno" id="regno" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Registration No" required onBlur="checkRegnoAvailability()">
									<label for="regno" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Registration No</label>
									<span id="user-reg-availability" class="text-xs text-red-500 absolute -bottom-5 left-1 mt-1 block"></span>
								</div>
								
								<div class="relative group">
									<input type="email" name="email" id="email" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Email Address" required onBlur="checkAvailability()">
									<label for="email" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Email Address</label>
									<span id="user-availability-status" class="text-xs text-red-500 absolute -bottom-5 left-1 mt-1 block"></span>
								</div>
								
								<div class="relative group">
									<input type="text" name="fname" id="fname" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="First Name" required>
									<label for="fname" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">First Name</label>
								</div>
								
								<div class="relative group">
									<input type="text" name="mname" id="mname" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Middle Name">
									<label for="mname" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Middle Name (Optional)</label>
								</div>
								
								<div class="relative group">
									<input type="text" name="lname" id="lname" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Last Name" required>
									<label for="lname" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Last Name</label>
								</div>
								
								<div class="relative group">
									<select name="gender" id="gender" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
										<option value="" disabled selected>Select Gender</option>
										<option value="male">Male</option>
										<option value="female">Female</option>
										<option value="others">Others</option>
									</select>
								</div>
								
								<div class="relative group">
									<input type="text" name="contact" id="contact" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Contact Number" required>
									<label for="contact" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Contact Number</label>
								</div>
							</div>
							
							<div class="pt-6 mt-6 border-t border-slate-100">
								<h4 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-4">Security</h4>
								<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
									<div class="relative group">
										<input type="password" name="password" id="password" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Password" required>
										<label for="password" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Password</label>
									</div>
									
									<div class="relative group">
										<input type="password" name="cpassword" id="cpassword" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Confirm Password" required>
										<label for="cpassword" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Confirm Password</label>
									</div>
								</div>
							</div>
							
							<div class="flex items-center justify-end gap-4 pt-4">
								<button type="reset" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium transition-colors">
									Reset
								</button>
								<button type="submit" name="submit" class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 hover:shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5">
									Register Account
								</button>
							</div>
						</form>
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

		function checkAvailability() {
			jQuery.ajax({
				url: "check_availability.php",
				data:'emailid='+$("#email").val(),
				type: "POST",
				success:function(data){
					$("#user-availability-status").html(data);
				},
				error:function () {}
			});
		}

		function checkRegnoAvailability() {
			jQuery.ajax({
				url: "check_availability.php",
				data:'regno='+$("#regno").val(),
				type: "POST",
				success:function(data){
					$("#user-reg-availability").html(data);
				},
				error:function () {}
			});
		}
	</script>
</body>
</html>