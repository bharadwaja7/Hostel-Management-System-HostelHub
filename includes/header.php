<?php if(isset($_SESSION['id']))
{ ?>
	<div class="brand clearfix bg-indigo-600 shadow-md fixed w-full z-50 top-0 h-16 flex items-center justify-between px-6 transition-all duration-300">
		<a href="dashboard.php" class="logo text-white text-xl font-semibold tracking-wide flex items-center gap-2">
			<i class="fa fa-building-o"></i> Hostel Management
		</a>
		<span class="menu-btn lg:hidden cursor-pointer text-white text-2xl hover:text-indigo-200 transition-colors"><i class="fa fa-bars"></i></span>
		
		<ul class="ts-profile-nav hidden lg:flex items-center">
			<li class="ts-account relative group">
				<a href="#" class="flex items-center gap-2 text-white bg-indigo-700 hover:bg-indigo-800 px-4 py-2 rounded-lg transition-colors cursor-pointer">
					<img src="img/ts-avatar.jpg" class="ts-avatar rounded-full w-8 h-8 object-cover border-2 border-indigo-300" alt=""> 
					<span class="font-medium text-sm">Account</span>
					<i class="fa fa-angle-down text-xs transition-transform group-hover:rotate-180"></i>
				</a>
				<ul class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right border border-gray-100 overflow-hidden">
					<li><a href="my-profile.php" class="block px-4 py-3 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors"><i class="fa fa-user mr-2"></i>My Account</a></li>
					<li><a href="logout.php" class="block px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors border-t border-gray-100"><i class="fa fa-sign-out mr-2"></i>Logout</a></li>
				</ul>
			</li>
		</ul>
	</div>
<?php
} else { ?>
	<div class="brand clearfix bg-indigo-600 shadow-md fixed w-full z-50 top-0 h-16 flex items-center justify-between px-6 transition-all duration-300">
		<a href="index.php" class="logo text-white text-xl font-semibold tracking-wide flex items-center gap-2">
			<i class="fa fa-building-o"></i> Hostel Management
		</a>
		<span class="menu-btn lg:hidden cursor-pointer text-white text-2xl hover:text-indigo-200 transition-colors"><i class="fa fa-bars"></i></span>
	</div>
<?php } ?>