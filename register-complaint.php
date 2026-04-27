<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();
$aid=$_SESSION['id'];

if(isset($_POST['submit']))
{
// Posted Values
$complainttype=$_POST['ctype'];
$complaintdetails=$_POST['cdetails'];
$imgfile=$_FILES["image"]["name"];
$cnumber=mt_rand(100000000,999999999);

if($imgfile!=''):
// get the image extension
$extension = substr($imgfile,strlen($imgfile)-4,strlen($imgfile));
// allowed extensions
$allowed_extensions = array(".jpg","jpeg",".png",".gif",'.pdf');
// Validation for allowed extensions .in_array() function searches an array for a specific value.
if(!in_array($extension,$allowed_extensions))
{
echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
}
else
{
//rename the image file
$imgnewfile=md5($imgfile.time()).$extension;
// Code for move image into directory
move_uploaded_file($_FILES["image"]["tmp_name"],"comnplaintdoc/".$imgnewfile);


$query="insert into  complaints(ComplainNumber,userId,complaintType,complaintDetails,complaintDoc) values(?,?,?,?,?)";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('iisss',$cnumber,$aid,$complainttype,$complaintdetails,$imgnewfile);
$stmt->execute();

echo "<script>alert('Complaint registerd. Complaint number is :  is: $cnumber');</script>";
echo "<script type='text/javascript'> document.location = 'my-complaints.php'; </script>";
}
else:

// Query for insertion data into database
$query="insert into  complaints(ComplainNumber,userId,complaintType,complaintDetails,complaintDoc) values(?,?,?,?,?)";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('iisss',$cnumber,$aid,$complainttype,$complaintdetails,$imgnewfile);
$stmt->execute();

echo "<script>alert('Complaint registerd. Complaint number is :  is: $cnumber');</script>";
echo "<script type='text/javascript'> document.location = 'my-complaints.php'; </script>";
endif;
}

?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Register Complaint">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Register Complaint</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">
	<?php include('includes/header.php');?>
	
	<div class="ts-main-content flex-1 flex">
		<?php include('includes/sidebar.php');?>
		
		<div class="content-wrapper w-full lg:ml-64 pt-16 transition-all duration-300">
			<div class="container mx-auto px-4 py-8">
				
				<div class="flex items-center justify-between mb-8">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Register Complaint</h2>
						<p class="text-slate-500 mt-1">Submit a new issue or request for the administration</p>
					</div>
				</div>

				<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden glass-panel max-w-3xl mx-auto">
					<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center gap-3">
						<i class="fa fa-exclamation-circle text-indigo-600 text-xl"></i>
						<h3 class="text-lg font-semibold text-indigo-900">Complaint Details</h3>
					</div>
					
					<div class="p-6 sm:p-8">
						<form method="post" action="" name="complaint" enctype="multipart/form-data" class="space-y-6">
							
							<div class="space-y-6">
								<div class="relative group">
									<label class="block text-sm font-medium text-slate-700 mb-1">Complaint Type <span class="text-red-500">*</span></label>
									<div class="relative">
										<select name="ctype" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700 appearance-none" required>
											<option value="">Select Complaint Type</option>
											<option value="Food Related">Food Related</option>
											<option value="Room Related">Room Related</option>
											<option value="Fee Related">Fee Related</option>
											<option value="Electrical">Electrical</option>
											<option value="Plumbing">Plumbing</option>
											<option value="Discipline">Discipline</option>
											<option value="Other">Other</option>
										</select>
										<div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
											<i class="fa fa-angle-down"></i>
										</div>
									</div>
								</div>
								
								<div class="relative group">
									<label class="block text-sm font-medium text-slate-700 mb-1">Explain the Complaint <span class="text-red-500">*</span></label>
									<textarea name="cdetails" id="cdetails" rows="5" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700 resize-none" placeholder="Please provide detailed information about your issue..." required></textarea>
								</div>
								
								<div class="relative group border-2 border-dashed border-slate-300 rounded-lg p-6 hover:bg-slate-50 transition-colors text-center">
									<label class="block text-sm font-medium text-slate-700 mb-3">Supporting File / Image (Optional)</label>
									<div class="flex justify-center items-center">
										<input type="file" name="image" id="image" class="block w-full max-w-sm text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all cursor-pointer">
									</div>
									<p class="text-xs text-slate-400 mt-2">Allowed formats: JPG, PNG, GIF, PDF (Max size: 2MB)</p>
								</div>
							</div>
							
							<div class="flex items-center justify-end gap-4 pt-6 mt-6 border-t border-slate-100">
								<button type="reset" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium transition-colors">
									Clear Form
								</button>
								<button type="submit" name="submit" class="px-8 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 hover:shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
									<i class="fa fa-paper-plane"></i> Submit Complaint
								</button>
							</div>
						</form>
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