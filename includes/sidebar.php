<nav class="ts-sidebar bg-slate-800 w-64 h-screen fixed left-0 top-16 overflow-y-auto transition-transform transform -translate-x-full lg:translate-x-0 z-40 shadow-xl border-r border-slate-700">
	<ul class="ts-sidebar-menu mt-4">
		<li class="ts-label text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-3">Main Navigation</li>
		<?PHP if(isset($_SESSION['id'])) { ?>
			<li><a href="dashboard.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-desktop w-5 text-center"></i> Dashboard</a></li>
			<li><a href="book-hostel.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-bed w-5 text-center"></i> Book Hostel</a></li>
			<li><a href="room-details.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-info-circle w-5 text-center"></i> Room Details</a></li>
			<li><a href="register-complaint.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-exclamation-triangle w-5 text-center"></i> Register Complaint</a></li>
			<li><a href="my-complaints.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-list-alt w-5 text-center"></i> My Complaints</a></li>
			<li><a href="feedback.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-comments w-5 text-center"></i> Feedback</a></li>
			<li class="ts-label text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-3 mt-4 border-t border-slate-700 pt-4">Account Settings</li>
			<li><a href="my-profile.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-user w-5 text-center"></i> My Profile</a></li>
			<li><a href="change-password.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-key w-5 text-center"></i> Change Password</a></li>
			<li><a href="access-log.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-history w-5 text-center"></i> Access Log</a></li>
			<li><a href="payment.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-qrcode w-5 text-center"></i> Payments</a></li>
		<?php } else { ?>
			<li><a href="registration.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-user-plus w-5 text-center"></i> User Registration</a></li>
			<li><a href="index.php" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-sign-in w-5 text-center"></i> User Login</a></li>
			<li><a href="admin" class="block px-6 py-3 text-slate-300 hover:bg-slate-700 hover:text-white transition-colors border-l-4 border-transparent hover:border-indigo-500 flex items-center gap-3"><i class="fa fa-lock w-5 text-center"></i> Admin Login</a></li>
		<?php } ?>
	</ul>
</nav>