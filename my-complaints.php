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
	<meta name="description" content="My Complaints">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>My Complaints</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
	
	<!-- DataTables CSS for Tailwind -->
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
	
	<style>
		/* Custom DataTables Tailwind overrides */
		.dataTables_wrapper .dataTables_length select {
			@apply border border-slate-200 rounded px-2 py-1 mx-1 outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white;
		}
		.dataTables_wrapper .dataTables_filter input {
			@apply border border-slate-200 rounded px-3 py-1.5 ml-2 outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white;
		}
		.dataTables_wrapper .dataTables_paginate .paginate_button.current {
			@apply bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-700 hover:text-white rounded;
			background: #4f46e5 !important;
			color: white !important;
			border-color: #4f46e5 !important;
		}
		.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
			@apply bg-indigo-50 border-indigo-200 text-indigo-700;
			background: #eef2ff !important;
			color: #4338ca !important;
			border-color: #c7d2fe !important;
		}
		table.dataTable.no-footer {
			@apply border-b border-slate-200;
		}
		table.dataTable thead th {
			@apply border-b border-slate-200 text-slate-600 font-semibold text-sm bg-slate-50 py-4;
		}
		table.dataTable tbody td {
			@apply border-b border-slate-100 py-4 text-sm text-slate-700 align-middle;
		}
		table.dataTable tbody tr:hover {
			@apply bg-slate-50/50;
		}
	</style>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col">
	<?php include('includes/header.php');?>

	<div class="ts-main-content flex-1 flex">
		<?php include('includes/sidebar.php');?>
		
		<div class="content-wrapper w-full lg:ml-64 pt-16 transition-all duration-300">
			<div class="container mx-auto px-4 py-8">
				
				<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">My Complaints</h2>
						<p class="text-slate-500 mt-1">Track the status of your registered complaints</p>
					</div>
					<a href="register-complaint.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg shadow-sm hover:shadow-md transition-all font-medium flex items-center gap-2 self-start md:self-auto">
						<i class="fa fa-plus"></i> New Complaint
					</a>
				</div>

				<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden glass-panel">
					<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center justify-between">
						<div class="flex items-center gap-3">
							<i class="fa fa-list text-indigo-600 text-xl"></i>
							<h3 class="text-lg font-semibold text-indigo-900">Complaint History</h3>
						</div>
					</div>
					
					<div class="p-6">
						<div class="overflow-x-auto">
							<table id="zctb" class="w-full text-left" style="width:100%">
								<thead>
									<tr>
										<th class="px-4">Sno.</th>
										<th class="px-4">Complaint No.</th>
										<th class="px-4">Complaint Type</th>
										<th class="px-4">Status</th>
										<th class="px-4">Reg. Date</th>
										<th class="px-4 text-center">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php	
									$aid=$_SESSION['id'];
									$ret="select * from complaints where userId=?";
									$stmt= $mysqli->prepare($ret) ;
									$stmt->bind_param('i',$aid);
									$stmt->execute() ;
									$res=$stmt->get_result();
									$cnt=1;
									while($row=$res->fetch_object()) {
									?>
									<tr>
										<td class="px-4"><?php echo $cnt;?></td>
										<td class="px-4 font-medium text-indigo-600">#<?php echo $row->ComplainNumber;?></td>
										<td class="px-4">
											<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200">
												<?php echo $row->complaintType;?>
											</span>
										</td>
										<td class="px-4">
											<?php 
											$cstatus=$row->complaintStatus;
											if($cstatus=='' || $cstatus=='New'): ?>
												<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
													<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> New
												</span>
											<?php elseif($cstatus=='In Process'): ?>
												<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
													<span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span> In Process
												</span>
											<?php elseif($cstatus=='Closed'): ?>
												<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
													<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Closed
												</span>
											<?php else: ?>
												<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-50 text-slate-700 border border-slate-200">
													<?php echo $cstatus; ?>
												</span>
											<?php endif; ?>
										</td>
										<td class="px-4 text-slate-500"><?php echo date("d M Y", strtotime($row->registrationDate));?></td>
										<td class="px-4 text-center">
											<a href="complaint-details.php?cid=<?php echo $row->id;?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-colors" title="View Full Details">
												<i class="fa fa-eye"></i>
											</a>
										</td>
									</tr>
									<?php
									$cnt=$cnt+1;
									} ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	
	<script>
		// Mobile menu toggle
		document.querySelector('.menu-btn').addEventListener('click', function() {
			document.querySelector('.ts-sidebar').classList.toggle('-translate-x-full');
		});

		// Initialize DataTables
		$(document).ready(function() {
			$('#zctb').DataTable({
				"pageLength": 10,
				"language": {
					"search": "Filter records:",
					"lengthMenu": "Show _MENU_ entries"
				}
			});
		});
	</script>
</body>
</html>
