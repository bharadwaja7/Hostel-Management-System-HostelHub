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
	<meta name="description" content="Room Details">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Room Details</title>
	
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
				
				<div class="flex items-center justify-between mb-8 print:hidden">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Room Details</h2>
						<p class="text-slate-500 mt-1">View your complete hostel booking information.</p>
					</div>
					<button onclick="window.print()" class="bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-indigo-600 px-4 py-2 rounded-lg shadow-sm transition-all flex items-center gap-2 font-medium">
						<i class="fa fa-print"></i> Print Details
					</button>
				</div>

				<div id="print-area" class="max-w-5xl mx-auto space-y-6">
					
					<?php	
					$aid=$_SESSION['login'];
					$ret="select * from registration where (emailid=? || regno=?)";
					$stmt= $mysqli->prepare($ret) ;
					$stmt->bind_param('ss',$aid,$aid);
					$stmt->execute() ;
					$res=$stmt->get_result();
					while($row=$res->fetch_object()) { 
					?>

					<!-- Overview Header -->
					<div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-4">
						<div class="flex items-center gap-4">
							<div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center text-2xl backdrop-blur-sm">
								<i class="fa fa-bed"></i>
							</div>
							<div>
								<h3 class="text-2xl font-bold">Room <?php echo $row->roomno;?></h3>
								<p class="text-indigo-200">Registered on: <?php echo date("d M Y", strtotime($row->postingDate));?></p>
							</div>
						</div>
						<div class="bg-white/10 px-4 py-2 rounded-lg backdrop-blur-sm border border-white/20 text-center">
							<p class="text-indigo-200 text-sm uppercase tracking-wider font-semibold">Total Fee</p>
							<p class="text-2xl font-bold text-white">
								₹<?php 
								$fpm=$row->feespm;
								$dr=$row->duration;
								$hf=$dr*$fpm;
								$ff = ($row->foodstatus==1) ? (2000*$dr) : 0;
								echo $hf+$ff;
								?>
							</p>
						</div>
					</div>

					<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
						
						<!-- Room Info Card -->
						<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
							<div class="bg-emerald-50 border-b border-emerald-100 px-6 py-4">
								<h3 class="text-lg font-semibold text-emerald-900 flex items-center gap-2">
									<i class="fa fa-info-circle text-emerald-600"></i> Booking Information
								</h3>
							</div>
							<div class="p-0">
								<table class="w-full text-left border-collapse">
									<tbody class="divide-y divide-slate-100">
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500 w-1/2">Seater</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->seater;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Duration</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->duration;?> Months</td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Stay From</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo date("d M Y", strtotime($row->stayfrom));?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Food Status</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium">
												<?php if($row->foodstatus==0): ?>
													<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">Without Food</span>
												<?php else: ?>
													<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">With Food</span>
												<?php endif; ?>
											</td>
										</tr>
										<tr class="bg-slate-50/50">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Fees Breakdown</th>
											<td class="py-3 px-6 text-sm text-slate-600">
												<div>Hostel: ₹<?php echo $hf; ?></div>
												<div>Food: ₹<?php echo $ff; ?></div>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>

						<!-- Personal Info Card -->
						<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
							<div class="bg-indigo-50 border-b border-indigo-100 px-6 py-4">
								<h3 class="text-lg font-semibold text-indigo-900 flex items-center gap-2">
									<i class="fa fa-user text-indigo-600"></i> Personal Details
								</h3>
							</div>
							<div class="p-0">
								<table class="w-full text-left border-collapse">
									<tbody class="divide-y divide-slate-100">
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500 w-1/3">Full Name</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->firstName;?> <?php echo $row->middleName;?> <?php echo $row->lastName;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Registration No</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->regno;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Course</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->course;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Contact</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->contactno;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Email</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->emailid;?></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>

					</div>

					<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
						
						<!-- Emergency Contact Card -->
						<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
							<div class="bg-red-50 border-b border-red-100 px-6 py-4">
								<h3 class="text-lg font-semibold text-red-900 flex items-center gap-2">
									<i class="fa fa-phone text-red-600"></i> Emergency Contacts
								</h3>
							</div>
							<div class="p-0">
								<table class="w-full text-left border-collapse">
									<tbody class="divide-y divide-slate-100">
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500 w-1/2">Emergency No.</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->egycontactno;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Guardian Name</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->guardianName;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Relation</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->guardianRelation;?></td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-3 px-6 text-sm font-medium text-slate-500">Guardian Contact</th>
											<td class="py-3 px-6 text-sm text-slate-800 font-medium"><?php echo $row->guardianContactno;?></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>

						<!-- Addresses Card -->
						<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
							<div class="bg-amber-50 border-b border-amber-100 px-6 py-4">
								<h3 class="text-lg font-semibold text-amber-900 flex items-center gap-2">
									<i class="fa fa-map-marker text-amber-600"></i> Addresses
								</h3>
							</div>
							<div class="p-0">
								<table class="w-full text-left border-collapse">
									<tbody class="divide-y divide-slate-100">
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-4 px-6 text-sm font-medium text-slate-500 align-top w-1/3">Correspondence</th>
											<td class="py-4 px-6 text-sm text-slate-800 leading-relaxed">
												<?php echo $row->corresAddress;?><br />
												<?php echo $row->corresCIty;?>, <?php echo $row->corresPincode;?><br />
												<?php echo $row->corresState;?>
											</td>
										</tr>
										<tr class="hover:bg-slate-50 transition-colors">
											<th class="py-4 px-6 text-sm font-medium text-slate-500 align-top">Permanent</th>
											<td class="py-4 px-6 text-sm text-slate-800 leading-relaxed">
												<?php echo $row->pmntAddress;?><br />
												<?php echo $row->pmntCity;?>, <?php echo $row->pmntPincode;?><br />
												<?php echo $row->pmnatetState;?>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>

					</div>

					<?php } ?>
				</div>

			</div>
		</div>
	</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script>
		// Mobile menu toggle
		document.querySelector('.menu-btn').addEventListener('click', function() {
			document.querySelector('.ts-sidebar').classList.toggle('-translate-x-full');
		});
	</script>
	
	<style>
		@media print {
			body { background-color: white !important; }
			.ts-sidebar, .brand, .menu-btn, .print\:hidden { display: none !important; }
			.content-wrapper { margin-left: 0 !important; padding-top: 0 !important; }
			.container { max-width: 100% !important; padding: 0 !important; }
			#print-area { margin: 0 !important; }
			.shadow-sm, .shadow-md { box-shadow: none !important; }
			.border { border-color: #e2e8f0 !important; }
			.bg-indigo-600 { background-color: #4f46e5 !important; -webkit-print-color-adjust: exact; color: white !important; }
		}
	</style>
</body>
</html>
