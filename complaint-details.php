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
	<meta name="description" content="Complaint Details">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Complaint Details</title>
	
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
				
				<?php	
				$aid=$_SESSION['id'];
				$cid=$_GET['cid'];
				$ret="select * from complaints where (id=? and userId=?)";
				$stmt= $mysqli->prepare($ret) ;
				$stmt->bind_param('is',$cid,$aid);
				$stmt->execute() ;
				$res=$stmt->get_result();
				$cnt=1;
				while($row=$res->fetch_object()) {
				?>

				<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4 print:hidden">
					<div>
						<div class="flex items-center gap-3">
							<a href="my-complaints.php" class="text-slate-400 hover:text-indigo-600 transition-colors">
								<i class="fa fa-arrow-left"></i>
							</a>
							<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Complaint Details</h2>
						</div>
						<p class="text-slate-500 mt-1 ml-7">Viewing details for complaint #<?php echo $row->ComplainNumber;?></p>
					</div>
					<button onclick="window.print()" class="bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-indigo-600 px-4 py-2 rounded-lg shadow-sm transition-all flex items-center gap-2 font-medium self-start md:self-auto">
						<i class="fa fa-print"></i> Print Details
					</button>
				</div>

				<div id="print-area" class="max-w-4xl mx-auto space-y-6">
					
					<!-- Overview Header -->
					<div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-4">
						<div class="flex items-center gap-4">
							<div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center text-2xl backdrop-blur-sm">
								<i class="fa fa-ticket"></i>
							</div>
							<div>
								<h3 class="text-2xl font-bold">#<?php echo $row->ComplainNumber;?></h3>
								<p class="text-indigo-200">Registered: <?php echo date("d M Y h:i A", strtotime($row->registrationDate));?></p>
							</div>
						</div>
						
						<?php 
						$cstatus=$row->complaintStatus;
						if($cstatus=='' || $cstatus=='New'): ?>
							<div class="bg-amber-500/20 px-4 py-2 rounded-lg backdrop-blur-sm border border-amber-500/30 text-amber-50 text-center flex items-center gap-2">
								<span class="w-2 h-2 rounded-full bg-amber-400"></span>
								<span class="font-semibold uppercase tracking-wider text-sm">New Request</span>
							</div>
						<?php elseif($cstatus=='In Process'): ?>
							<div class="bg-blue-500/20 px-4 py-2 rounded-lg backdrop-blur-sm border border-blue-500/30 text-blue-50 text-center flex items-center gap-2">
								<span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
								<span class="font-semibold uppercase tracking-wider text-sm">In Process</span>
							</div>
						<?php elseif($cstatus=='Closed'): ?>
							<div class="bg-emerald-500/20 px-4 py-2 rounded-lg backdrop-blur-sm border border-emerald-500/30 text-emerald-50 text-center flex items-center gap-2">
								<span class="w-2 h-2 rounded-full bg-emerald-400"></span>
								<span class="font-semibold uppercase tracking-wider text-sm">Closed</span>
							</div>
						<?php else: ?>
							<div class="bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm border border-white/30 text-white text-center flex items-center gap-2">
								<span class="w-2 h-2 rounded-full bg-slate-300"></span>
								<span class="font-semibold uppercase tracking-wider text-sm"><?php echo $cstatus; ?></span>
							</div>
						<?php endif; ?>
					</div>

					<!-- Complaint Information Card -->
					<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
						<div class="bg-slate-50 border-b border-slate-100 px-6 py-4">
							<h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
								<i class="fa fa-info-circle text-slate-400"></i> Complaint Information
							</h3>
						</div>
						<div class="p-6">
							<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
								<div>
									<h4 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-1">Complaint Type</h4>
									<p class="text-lg font-medium text-slate-800">
										<?php echo $row->complaintType;?>
									</p>
								</div>
								<div>
									<h4 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-1">Supporting Document</h4>
									<?php $cdoc=$row->complaintDoc;
									if($cdoc==''): ?>
										<p class="text-slate-400 italic">No document attached</p>
									<?php else: ?>
										<a href="comnplaintdoc/<?php echo $cdoc;?>" target="_blank" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium">
											<i class="fa fa-paperclip"></i> View Attachment
										</a>
									<?php endif; ?>
								</div>
							</div>
							
							<div class="border-t border-slate-100 pt-6">
								<h4 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-3">Complaint Details</h4>
								<div class="bg-slate-50 rounded-xl p-5 border border-slate-100 text-slate-700 whitespace-pre-wrap leading-relaxed"><?php echo htmlspecialchars($row->complaintDetails);?></div>
							</div>
						</div>
					</div>

					<!-- Complaint History -->
					<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
						<div class="bg-slate-50 border-b border-slate-100 px-6 py-4">
							<h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
								<i class="fa fa-history text-slate-400"></i> Action History
							</h3>
						</div>
						<div class="p-0">
							<?php 
							$query="select * from complainthistory where (complaintid=?) order by postingDate asc";
							$stmt1= $mysqli->prepare($query) ;
							$stmt1->bind_param('i',$cid);
							$stmt1->execute() ;
							$res1=$stmt1->get_result();
							
							if($res1->num_rows > 0) {
							?>
							<table class="w-full text-left border-collapse">
								<thead class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
									<tr>
										<th class="py-3 px-6 font-medium">Date & Time</th>
										<th class="py-3 px-6 font-medium">Status</th>
										<th class="py-3 px-6 font-medium">Admin Remark</th>
									</tr>
								</thead>
								<tbody class="divide-y divide-slate-100">
									<?php while($row1=$res1->fetch_object()) { ?>
									<tr class="hover:bg-slate-50/50 transition-colors">
										<td class="py-4 px-6 text-sm text-slate-600 whitespace-nowrap">
											<?php echo date("d M Y h:i A", strtotime($row1->postingDate));?>
										</td>
										<td class="py-4 px-6">
											<?php 
											$hstatus=$row1->compalintStatus;
											if($hstatus=='In Process'): ?>
												<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">In Process</span>
											<?php elseif($hstatus=='Closed'): ?>
												<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Closed</span>
											<?php else: ?>
												<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800"><?php echo $hstatus; ?></span>
											<?php endif; ?>
										</td>
										<td class="py-4 px-6 text-sm text-slate-800">
											<?php echo htmlspecialchars($row1->complaintRemark);?>
										</td>
									</tr>
									<?php } ?>
								</tbody>
							</table>
							<?php } else { ?>
								<div class="p-8 text-center flex flex-col items-center justify-center text-slate-400">
									<i class="fa fa-clock-o text-4xl mb-3 text-slate-200"></i>
									<p class="text-lg font-medium text-slate-600">No action taken yet</p>
									<p class="text-sm mt-1">Your complaint is currently under review.</p>
								</div>
							<?php } ?>
						</div>
					</div>

				</div>
				<?php } ?>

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
