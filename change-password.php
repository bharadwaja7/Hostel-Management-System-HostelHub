<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();
$ai=$_SESSION['id'];
// code for change password
if(isset($_POST['changepwd']))
{
  $op=$_POST['oldpassword'];
  $np=$_POST['newpassword'];
$udate=date('d-m-Y h:i:s', time());;
	$sql="SELECT password FROM userregistration where password=?";
	$chngpwd = $mysqli->prepare($sql);
	$chngpwd->bind_param('s',$op);
	$chngpwd->execute();
	$chngpwd->store_result(); 
    $row_cnt=$chngpwd->num_rows;;
	if($row_cnt>0)
	{
		$con="update userregistration set password=?,passUdateDate=?  where id=?";
$chngpwd1 = $mysqli->prepare($con);
$chngpwd1->bind_param('ssi',$np,$udate,$ai);
  $chngpwd1->execute();
		$_SESSION['msg']="Password Changed Successfully !!";
	}
	else
	{
		$_SESSION['msg']="Old Password not match !!";
	}	
	

}
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Change Password">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Change Password</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
	
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript">
	function valid()
	{
		if(document.changepwd.newpassword.value!= document.changepwd.cpassword.value)
		{
			alert("Password and Re-Type Password Field do not match  !!");
			document.changepwd.cpassword.focus();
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
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Change Password</h2>
						<p class="text-slate-500 mt-1">Update your account security credentials</p>
					</div>
					
					<?php 
					$result ="SELECT passUdateDate FROM userregistration WHERE id=?";
					$stmt = $mysqli->prepare($result);
					$stmt->bind_param('i',$ai);
					$stmt->execute();
					$stmt -> bind_result($result);
					$stmt -> fetch(); 
					?>
					<div class="hidden sm:flex items-center gap-2 text-sm text-slate-500 bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
						<i class="fa fa-clock-o text-indigo-500"></i> Last Updated: <?php echo $result ? $result : 'Never';?> 
					</div>
				</div>

				<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden glass-panel max-w-2xl mx-auto mt-12">
					<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center gap-3">
						<i class="fa fa-lock text-indigo-600 text-xl"></i>
						<h3 class="text-lg font-semibold text-indigo-900">Security Settings</h3>
					</div>
					
					<div class="p-6 sm:p-8">
						<form method="post" name="changepwd" id="change-pwd" onSubmit="return valid();" class="space-y-6">
							
							<?php if(isset($_POST['changepwd'])) { 
								if($_SESSION['msg']=="Password Changed Successfully !!") {
							?>
								<div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-lg">
									<p class="text-green-700 font-medium"><?php echo htmlentities($_SESSION['msg']); ?></p>
								</div>
							<?php } else { ?>
								<div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
									<p class="text-red-700 font-medium"><?php echo htmlentities($_SESSION['msg']); ?></p>
								</div>
							<?php }
								$_SESSION['msg']="";
							} ?>
							
							<div class="space-y-6">
								<div class="relative group">
									<input type="password" name="oldpassword" id="oldpassword" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Old Password" onBlur="checkpass()" required>
									<label for="oldpassword" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Old Password</label>
									<span id="password-availability-status" class="text-xs text-red-500 absolute -bottom-5 left-1 mt-1 block"></span>
								</div>
								
								<div class="relative group">
									<input type="password" name="newpassword" id="newpassword" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="New Password" required>
									<label for="newpassword" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">New Password</label>
								</div>
								
								<div class="relative group">
									<input type="password" name="cpassword" id="cpassword" class="floating-input w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all peer placeholder-transparent" placeholder="Confirm Password" required>
									<label for="cpassword" class="absolute left-4 top-3 text-slate-400 pointer-events-none transition-all peer-focus:-translate-y-6 peer-focus:scale-85 peer-focus:text-indigo-600 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 bg-white px-1">Confirm Password</label>
								</div>
							</div>
							
							<div class="flex items-center justify-end gap-4 pt-6 mt-6 border-t border-slate-100">
								<button type="reset" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium transition-colors">
									Cancel
								</button>
								<button type="submit" name="changepwd" class="px-8 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 hover:shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
									<i class="fa fa-key"></i> Change Password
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

		function checkpass() {
			jQuery.ajax({
				url: "check_availability.php",
				data:'oldpassword='+$("#oldpassword").val(),
				type: "POST",
				success:function(data){
					$("#password-availability-status").html(data);
				},
				error:function (){}
			});
		}
	</script>
</body>
</html>