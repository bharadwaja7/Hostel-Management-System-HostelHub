<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();
//code for registration
if(isset($_POST['submit']))
{
$roomno=$_POST['room'];
$seater=$_POST['seater'];
$feespm=$_POST['fpm'];
$foodstatus=$_POST['foodstatus'];
$stayfrom=$_POST['stayf'];
$duration=$_POST['duration'];
$course=$_POST['course'];
$regno=$_POST['regno'];
$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
$gender=$_POST['gender'];
$contactno=$_POST['contact'];
$emailid=$_POST['email'];
$emcntno=$_POST['econtact'];
$gurname=$_POST['gname'];
$gurrelation=$_POST['grelation'];
$gurcntno=$_POST['gcontact'];
$caddress=$_POST['address'];
$ccity=$_POST['city'];
$cstate=$_POST['state'];
$cpincode=$_POST['pincode'];
$paddress=$_POST['paddress'];
$pcity=$_POST['pcity'];
$pstate=$_POST['pstate'];
$ppincode=$_POST['ppincode'];
$query="insert into  registration(roomno,seater,feespm,foodstatus,stayfrom,duration,course,regno,firstName,middleName,lastName,gender,contactno,emailid,egycontactno,guardianName,guardianRelation,guardianContactno,corresAddress,corresCIty,corresState,corresPincode,pmntAddress,pmntCity,pmnatetState,pmntPincode) values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('iiiisisissssisississsisssi',$roomno,$seater,$feespm,$foodstatus,$stayfrom,$duration,$course,$regno,$fname,$mname,$lname,$gender,$contactno,$emailid,$emcntno,$gurname,$gurrelation,$gurcntno,$caddress,$ccity,$cstate,$cpincode,$paddress,$pcity,$pstate,$ppincode);
$stmt->execute();
echo"<script>alert('Student Succssfully register');</script>";
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Book Hostel">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Book Hostel</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script>
	function getSeater(val) {
	$.ajax({
	type: "POST",
	url: "get_seater.php",
	data:'roomid='+val,
	success: function(data){
	$('#seater').val(data);
	}
	});

	$.ajax({
	type: "POST",
	url: "get_seater.php",
	data:'rid='+val,
	success: function(data){
	$('#fpm').val(data);
	}
	});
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
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Book Hostel</h2>
						<p class="text-slate-500 mt-1">Fill the form below to book your room.</p>
					</div>
				</div>

				<?php
					$uid=$_SESSION['login'];
					$stmt=$mysqli->prepare("SELECT emailid FROM registration WHERE emailid=? || regno=? ");
					$stmt->bind_param('ss',$uid,$uid);
					$stmt->execute();
					$stmt -> bind_result($email);
					$rs=$stmt->fetch();
					$stmt->close();
					if($rs)
					{ ?>
						<div class="max-w-2xl mx-auto mt-8">
							<div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg shadow-sm">
								<div class="flex items-center gap-4">
									<div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center text-red-500 shrink-0">
										<i class="fa fa-exclamation-triangle text-xl"></i>
									</div>
									<div>
										<h3 class="text-lg font-bold text-red-800">Hostel Already Booked</h3>
										<p class="text-red-600 mt-1">You have already booked a hostel room. You cannot book another one.</p>
									</div>
								</div>
								<div class="mt-6 text-center">
									<a href="room-details.php" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-2.5 rounded-lg hover:bg-indigo-700 transition-colors font-medium">
										See My Room Details <i class="fa fa-arrow-right"></i>
									</a>
								</div>
							</div>
						</div>
				<?php } else { ?>
					
					<form method="post" action="" class="space-y-8 max-w-5xl mx-auto pb-12">
						
						<!-- Room Info Card -->
						<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
							<div class="bg-emerald-50/50 border-b border-emerald-100 px-6 py-4 flex items-center gap-3">
								<i class="fa fa-bed text-emerald-600 text-xl"></i>
								<h3 class="text-lg font-semibold text-emerald-900">Room Related Info</h3>
							</div>
							<div class="p-6">
								<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Room No.</label>
										<select name="room" id="room" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" onChange="getSeater(this.value);" onBlur="checkAvailability()" required> 
											<option value="">Select Room</option>
											<?php $query ="SELECT * FROM rooms";
											$stmt2 = $mysqli->prepare($query);
											$stmt2->execute();
											$res=$stmt2->get_result();
											while($row=$res->fetch_object()) { ?>
												<option value="<?php echo $row->room_no;?>"><?php echo $row->room_no;?></option>
											<?php } ?>
										</select> 
										<span id="room-availability-status" class="text-xs text-red-500 mt-1 block"></span>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Seater</label>
										<input type="text" name="seater" id="seater" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Fees Per Month</label>
										<input type="text" name="fpm" id="fpm" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-2">Food Status</label>
										<div class="flex items-center gap-6 mt-2">
											<label class="flex items-center gap-2 cursor-pointer">
												<input type="radio" value="0" name="foodstatus" checked class="w-4 h-4 text-indigo-600 border-slate-300 focus:ring-indigo-500">
												<span class="text-slate-700 text-sm">Without Food</span>
											</label>
											<label class="flex items-center gap-2 cursor-pointer">
												<input type="radio" value="1" name="foodstatus" class="w-4 h-4 text-indigo-600 border-slate-300 focus:ring-indigo-500">
												<span class="text-slate-700 text-sm">With Food (+Rs 2000/mo)</span>
											</label>
										</div>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Stay From</label>
										<input type="date" name="stayf" id="stayf" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Duration (Months)</label>
										<select name="duration" id="duration" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
											<option value="">Select Duration</option>
											<?php for($i=1; $i<=12; $i++) { echo "<option value='$i'>$i</option>"; } ?>
										</select>
									</div>
								</div>
							</div>
						</div>

						<!-- Personal Info Card -->
						<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
							<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center gap-3">
								<i class="fa fa-user text-indigo-600 text-xl"></i>
								<h3 class="text-lg font-semibold text-indigo-900">Personal Info</h3>
							</div>
							<div class="p-6">
								<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Course</label>
										<select name="course" id="course" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required> 
											<option value="">Select Course</option>
											<?php $query ="SELECT * FROM courses";
											$stmt2 = $mysqli->prepare($query);
											$stmt2->execute();
											$res=$stmt2->get_result();
											while($row=$res->fetch_object()) { ?>
												<option value="<?php echo $row->course_fn;?>"><?php echo $row->course_fn;?> (<?php echo $row->course_sn;?>)</option>
											<?php } ?>
										</select>
									</div>

									<?php	
									$aid=$_SESSION['id'];
									$ret="select * from userregistration where id=?";
									$stmt= $mysqli->prepare($ret) ;
									$stmt->bind_param('i',$aid);
									$stmt->execute() ;
									$res=$stmt->get_result();
									while($row=$res->fetch_object()) { ?>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Registration No</label>
										<input type="text" name="regno" id="regno" value="<?php echo $row->regNo;?>" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
										<input type="text" name="fname" id="fname" value="<?php echo $row->firstName;?>" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Middle Name</label>
										<input type="text" name="mname" id="mname" value="<?php echo $row->middleName;?>" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
										<input type="text" name="lname" id="lname" value="<?php echo $row->lastName;?>" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Gender</label>
										<input type="text" name="gender" value="<?php echo $row->gender;?>" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Contact No</label>
										<input type="text" name="contact" id="contact" value="<?php echo $row->contactNo;?>" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Email ID</label>
										<input type="email" name="email" id="email" value="<?php echo $row->email;?>" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed" readonly>
									</div>
									<?php } ?>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Emergency Contact</label>
										<input type="text" name="econtact" id="econtact" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Guardian Name</label>
										<input type="text" name="gname" id="gname" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Guardian Relation</label>
										<input type="text" name="grelation" id="grelation" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>

									<div class="relative group">
										<label class="block text-sm font-medium text-slate-700 mb-1">Guardian Contact No</label>
										<input type="text" name="gcontact" id="gcontact" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>
								</div>
							</div>
						</div>

						<!-- Addresses Grid -->
						<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
							
							<!-- Correspondence Address -->
							<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
								<div class="bg-amber-50/50 border-b border-amber-100 px-6 py-4 flex items-center gap-3">
									<i class="fa fa-map-marker text-amber-600 text-xl"></i>
									<h3 class="text-lg font-semibold text-amber-900">Correspondence Address</h3>
								</div>
								<div class="p-6 space-y-4">
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
										<textarea rows="3" name="address" id="address" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required></textarea>
									</div>
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">City</label>
										<input type="text" name="city" id="city" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">State</label>
										<select name="state" id="state" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required> 
											<option value="">Select State</option>
											<?php $query ="SELECT * FROM states";
											$stmt2 = $mysqli->prepare($query);
											$stmt2->execute();
											$res=$stmt2->get_result();
											while($row=$res->fetch_object()) { ?>
												<option value="<?php echo $row->State;?>"><?php echo $row->State;?></option>
											<?php } ?>
										</select>
									</div>
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">Pincode</label>
										<input type="text" name="pincode" id="pincode" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>
								</div>
							</div>

							<!-- Permanent Address -->
							<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
								<div class="bg-amber-50/50 border-b border-amber-100 px-6 py-4 flex items-center justify-between">
									<div class="flex items-center gap-3">
										<i class="fa fa-home text-amber-600 text-xl"></i>
										<h3 class="text-lg font-semibold text-amber-900">Permanent Address</h3>
									</div>
									<label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-slate-600">
										<input type="checkbox" name="adcheck" value="1" class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
										Same as Correspondence
									</label>
								</div>
								<div class="p-6 space-y-4">
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
										<textarea rows="3" name="paddress" id="paddress" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required></textarea>
									</div>
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">City</label>
										<input type="text" name="pcity" id="pcity" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">State</label>
										<select name="pstate" id="pstate" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required> 
											<option value="">Select State</option>
											<?php $query ="SELECT * FROM states";
											$stmt2 = $mysqli->prepare($query);
											$stmt2->execute();
											$res=$stmt2->get_result();
											while($row=$res->fetch_object()) { ?>
												<option value="<?php echo $row->State;?>"><?php echo $row->State;?></option>
											<?php } ?>
										</select>
									</div>
									<div>
										<label class="block text-sm font-medium text-slate-700 mb-1">Pincode</label>
										<input type="text" name="ppincode" id="ppincode" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700" required>
									</div>
								</div>
							</div>
							
						</div>

						<div class="flex items-center justify-end gap-4 pt-4">
							<button type="reset" class="px-6 py-2.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium transition-colors">
								Cancel
							</button>
							<button type="submit" name="submit" class="px-8 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all transform hover:-translate-y-0.5">
								Confirm Booking
							</button>
						</div>
					</form>
				<?php } ?>
				
			</div>
		</div>
	</div>
	
	<script>
		// Mobile menu toggle
		document.querySelector('.menu-btn').addEventListener('click', function() {
			document.querySelector('.ts-sidebar').classList.toggle('-translate-x-full');
		});

		// Copy address
		$(document).ready(function(){
			$('input[name="adcheck"]').click(function(){
				if($(this).prop("checked") == true){
					$('#paddress').val( $('#address').val() );
					$('#pcity').val( $('#city').val() );
					$('#pstate').val( $('#state').val() );
					$('#ppincode').val( $('#pincode').val() );
				} else {
					$('#paddress').val('');
					$('#pcity').val('');
					$('#pstate').val('');
					$('#ppincode').val('');
				}
			});
		});

		function checkAvailability() {
			jQuery.ajax({
				url: "check_availability.php",
				data:'roomno='+$("#room").val(),
				type: "POST",
				success:function(data){
					$("#room-availability-status").html(data);
				},
				error:function (){}
			});
		}
	</script>
</body>
</html>