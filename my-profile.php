<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();
$aid=$_SESSION['id'];
if(isset($_POST['update']))
{

$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
$gender=$_POST['gender'];
$contactno=$_POST['contact'];
$udate = date('d-m-Y h:i:s', time());
$query="update  userRegistration set firstName=?,middleName=?,lastName=?,gender=?,contactNo=?,updationDate=? where id=?";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('ssssisi',$fname,$mname,$lname,$gender,$contactno,$udate,$aid);
$stmt->execute();
echo"<script>alert('Profile updated Succssfully');</script>";
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="My Profile">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Profile Updation | Hostel Management</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
	
	<script type="text/javascript" src="js/jquery.min.js"></script>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">
	<?php include('includes/header.php');?>
	
	<div class="ts-main-content flex-1 flex">
		<?php include('includes/sidebar.php');?>
		
		<div class="content-wrapper w-full lg:ml-64 pt-16 transition-all duration-300">
			<div class="container mx-auto px-4 py-8">
				
				<?php	
				$aid=$_SESSION['id'];
				$udate = date('d-m-Y h:i:s', time());
				$ret="select * from userregistration where id=?";
				$stmt= $mysqli->prepare($ret) ;
				$stmt->bind_param('i',$aid);
				$stmt->execute() ;
				$res=$stmt->get_result();
				while($row=$res->fetch_object())
				{
				?>	
				
				<div class="flex items-center justify-between mb-8">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight"><?php echo $row->firstName;?>'s Profile</h2>
						<p class="text-slate-500 mt-1">Manage your personal information</p>
					</div>
					
					<div class="hidden sm:flex items-center gap-2 text-sm text-slate-500 bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
						<i class="fa fa-clock-o text-indigo-500"></i> Last Updated: <?php echo $row->updationDate ? $row->updationDate : 'Never';?> 
					</div>
				</div>

				<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden glass-panel max-w-4xl">
					<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center gap-3">
						<i class="fa fa-user text-indigo-600 text-xl"></i>
						<h3 class="text-lg font-semibold text-indigo-900">Personal Details</h3>
					</div>
					
					<div class="p-6 sm:p-8">
						<form method="post" action="" name="registration" class="space-y-6">
							
							<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
								
								<div class="relative group">
									<input type="text" name="regno" id="regno" class="floating-input w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent text-slate-500 cursor-not-allowed" placeholder="Registration No" required value="<?php echo $row->regNo;?>" readonly>
									<label for="regno" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-transparent px-1">Registration No (Read-only)</label>
								</div>
								
								<div class="relative group">
									<input type="email" name="email" id="email" class="floating-input w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent text-slate-500 cursor-not-allowed" placeholder="Email Address" required value="<?php echo $row->email;?>" readonly>
									<label for="email" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-transparent px-1">Email Address (Read-only)</label>
								</div>
								
								<div class="relative group">
									<input type="text" name="fname" id="fname" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="First Name" required value="<?php echo $row->firstName;?>">
									<label for="fname" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">First Name</label>
								</div>
								
								<div class="relative group">
									<input type="text" name="mname" id="mname" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Middle Name" value="<?php echo $row->middleName;?>">
									<label for="mname" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Middle Name (Optional)</label>
								</div>
								
								<div class="relative group">
									<input type="text" name="lname" id="lname" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Last Name" required value="<?php echo $row->lastName;?>">
									<label for="lname" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Last Name</label>
								</div>
								
								<div class="relative group">
									<select name="gender" id="gender" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
										<option value="<?php echo $row->gender;?>" selected><?php echo ucfirst($row->gender);?></option>
										<option value="male">Male</option>
										<option value="female">Female</option>
										<option value="others">Others</option>
									</select>
								</div>
								
								<div class="relative group md:col-span-2">
									<input type="text" name="contact" id="contact" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Contact Number" maxlength="10" required value="<?php echo $row->contactNo;?>">
									<label for="contact" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Contact Number</label>
								</div>
							</div>
							
							<div class="flex items-center justify-end gap-4 pt-6 mt-6 border-t border-slate-100">
								<button type="submit" name="update" class="px-8 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 hover:shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
									<i class="fa fa-save"></i> Update Profile
								</button>
							</div>
						</form>
					</div>
				</div>
				<?php } ?>
				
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