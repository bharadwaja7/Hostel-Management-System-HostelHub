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
$acceswardent=$_POST['acceswardent'];
$accesmember=$_POST['accesmember'];
$redproblem=$_POST['redproblem'];
$Room=$_POST['Room'];
$Mess=$_POST['Mess'];
$hstelsor=$_POST['hstelsor'];
$overall=$_POST['overall'];
$feedback=$_POST['feedback'];


// Query for insertion data into database
$query="insert into  feedback(AccessibilityWarden,AccessibilityMember,RedressalProblem,Room,Mess,HostelSurroundings,OverallRating,FeedbackMessage,userId) values(?,?,?,?,?,?,?,?,?)";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('ssssssssi',$acceswardent,$accesmember,$redproblem,$Room,$Mess,$hstelsor,$overall,$feedback,$aid);
$stmt->execute();

echo "<script>alert('Feedback registered succesfully');</script>";
echo "<script type='text/javascript'> document.location = 'feedback.php'; </script>";
}

?>

<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Hostel Feedback">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	<title>Hostel Feedback</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
	
	<style>
		.rating-radio:checked + label {
			background-color: #4f46e5;
			color: white;
			border-color: #4f46e5;
		}
	</style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">
	<?php include('includes/header.php');?>
	
	<div class="ts-main-content flex-1 flex">
		<?php include('includes/sidebar.php');?>
		
		<div class="content-wrapper w-full lg:ml-64 pt-16 transition-all duration-300">
			<div class="container mx-auto px-4 py-8">
				
				<div class="flex items-center justify-between mb-8">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Hostel Feedback</h2>
						<p class="text-slate-500 mt-1">Share your experience to help us improve</p>
					</div>
				</div>

				<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden glass-panel max-w-4xl mx-auto">
					
					<?php
					$uid=$_SESSION['login'];
					$stmt=$mysqli->prepare("SELECT emailid FROM registration WHERE emailid=? || regno=? ");
					$stmt->bind_param('ss',$uid,$uid);
					$stmt->execute();
					$stmt -> bind_result($email);
					$rs=$stmt->fetch();
					$stmt->close();
					if($rs) { 

						$ret=$mysqli->prepare("SELECT id FROM feedback WHERE userId=? ");
						$ret->bind_param('i',$aid);
						$ret->execute();
						$ret->bind_result($count);
						$ret->fetch();
						$ret->close();

						if($count>0) {
							// Feedback already submitted
							$ret="SELECT * FROM feedback WHERE userId=? ";
							$stmt= $mysqli->prepare($ret);
							$stmt->bind_param('i',$aid);
							$stmt->execute() ;
							$res=$stmt->get_result();
							while($row=$res->fetch_object()) { 
					?>
					<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center justify-between">
						<div class="flex items-center gap-3">
							<i class="fa fa-star text-indigo-600 text-xl"></i>
							<h3 class="text-lg font-semibold text-indigo-900">Your Submitted Feedback</h3>
						</div>
						<div class="text-sm text-slate-500 font-medium">
							<i class="fa fa-calendar mr-1"></i> <?php echo date("d M Y", strtotime($row->postinDate));?>
						</div>
					</div>
					
					<div class="p-6 sm:p-8">
						<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-8 flex items-start gap-3">
							<i class="fa fa-check-circle text-green-500 mt-0.5 text-lg"></i>
							<div>
								<p class="font-medium">Thank you for your feedback!</p>
								<p class="text-sm mt-1 text-green-600">Your response has been recorded and will be used to improve our services.</p>
							</div>
						</div>

						<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
							<div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
								<p class="text-sm font-medium text-slate-500 mb-1">Accessibility to Warden</p>
								<p class="text-lg font-semibold text-slate-800"><?php echo $row->AccessibilityWarden;?></p>
							</div>
							<div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
								<p class="text-sm font-medium text-slate-500 mb-1">Accessibility to Committee</p>
								<p class="text-lg font-semibold text-slate-800"><?php echo $row->AccessibilityMember;?></p>
							</div>
							<div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
								<p class="text-sm font-medium text-slate-500 mb-1">Redressal of Problems</p>
								<p class="text-lg font-semibold text-slate-800"><?php echo $row->RedressalProblem;?></p>
							</div>
							<div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
								<p class="text-sm font-medium text-slate-500 mb-1">Room Quality</p>
								<p class="text-lg font-semibold text-slate-800"><?php echo $row->Room;?></p>
							</div>
							<div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
								<p class="text-sm font-medium text-slate-500 mb-1">Mess Food & Service</p>
								<p class="text-lg font-semibold text-slate-800"><?php echo $row->Mess;?></p>
							</div>
							<div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
								<p class="text-sm font-medium text-slate-500 mb-1">Hostel Surroundings</p>
								<p class="text-lg font-semibold text-slate-800"><?php echo $row->HostelSurroundings;?></p>
							</div>
						</div>

						<div class="bg-indigo-50 rounded-xl p-6 border border-indigo-100 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
							<div class="text-indigo-900 font-medium text-lg">Overall Rating</div>
							<div class="px-6 py-2 bg-white rounded-full text-indigo-700 font-bold text-xl shadow-sm border border-indigo-200">
								<?php echo $row->OverallRating;?>
							</div>
						</div>

						<?php if(!empty($row->FeedbackMessage)): ?>
						<div>
							<p class="text-sm font-medium text-slate-500 mb-2">Additional Comments</p>
							<div class="bg-slate-50 rounded-xl p-5 border border-slate-100 text-slate-700 italic">
								"<?php echo htmlspecialchars($row->FeedbackMessage);?>"
							</div>
						</div>
						<?php endif; ?>

					</div>

					<?php } } else { ?>
					
					<!-- Feedback Form -->
					<div class="bg-indigo-50/50 border-b border-indigo-100 px-6 py-4 flex items-center gap-3">
						<i class="fa fa-commenting-o text-indigo-600 text-xl"></i>
						<h3 class="text-lg font-semibold text-indigo-900">Feedback Form</h3>
					</div>
					
					<div class="p-6 sm:p-8">
						<form method="post" action="" name="feedback" class="space-y-8">
							
							<?php
							// Helper function to render radio options
							function renderRatingOptions($name, $label) {
								$options = ['Excellent', 'Very Good', 'Good', 'Average', 'Below Average'];
								echo '<div class="space-y-3">';
								echo '<label class="block text-sm font-semibold text-slate-800">' . $label . ' <span class="text-red-500">*</span></label>';
								echo '<div class="grid grid-cols-2 sm:grid-cols-5 gap-2">';
								foreach($options as $index => $opt) {
									$id = $name . '_' . $index;
									echo '<div>';
									echo '<input type="radio" name="'.$name.'" id="'.$id.'" value="'.$opt.'" class="hidden rating-radio" required>';
									echo '<label for="'.$id.'" class="block w-full text-center px-2 py-2 border border-slate-200 rounded-lg cursor-pointer text-sm font-medium text-slate-600 hover:bg-slate-50 transition-colors">'.$opt.'</label>';
									echo '</div>';
								}
								echo '</div></div>';
							}
							?>

							<div class="space-y-8">
								<?php 
								renderRatingOptions('acceswardent', 'Accessibility to Warden');
								renderRatingOptions('accesmember', 'Accessibility to Hostel Committee members');
								renderRatingOptions('redproblem', 'Redressal of Problems');
								renderRatingOptions('Room', 'Room Quality');
								renderRatingOptions('Mess', 'Mess Food & Service');
								renderRatingOptions('hstelsor', 'Hostel Surroundings (e.g. Lawn, cleanliness)');
								renderRatingOptions('overall', 'Overall Experience Rating');
								?>
							</div>
							
							<div class="pt-4 border-t border-slate-100">
								<label for="feedback" class="block text-sm font-semibold text-slate-800 mb-2">Additional Comments / Suggestions (Optional)</label>
								<textarea name="feedback" id="feedback" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all text-slate-700 resize-none" placeholder="Let us know what we do well or what we can improve..."></textarea>
							</div>
							
							<div class="flex justify-end pt-4">
								<button type="submit" name="submit" class="px-8 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 hover:shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
									<i class="fa fa-paper-plane"></i> Submit Feedback
								</button>
							</div>
						</form>
					</div>

					<?php } } else { ?>
					
					<!-- Not Eligible -->
					<div class="p-12 text-center flex flex-col items-center justify-center text-slate-500">
						<div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-4">
							<i class="fa fa-lock text-3xl text-slate-400"></i>
						</div>
						<h3 class="text-xl font-bold text-slate-800 mb-2">Feedback Unavailable</h3>
						<p class="max-w-md mx-auto text-slate-600">You are not eligible to provide feedback at this time. Once you book a hostel and are allocated a room, the feedback form will become available to you.</p>
						<a href="book-hostel.php" class="mt-6 px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors font-medium">Book a Hostel</a>
					</div>
					
					<?php } ?>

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