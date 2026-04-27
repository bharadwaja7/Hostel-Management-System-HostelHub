<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();

$msg = "";
$userId = $_SESSION['id'];

// Handle Payment Confirmation
if(isset($_POST['submit_payment'])) {
    $transaction_id = $_POST['transaction_id'];
    $screenshot = $_FILES["payment_screenshot"]["name"];
    $temp_name = $_FILES["payment_screenshot"]["tmp_name"];
    
    // File upload path
    $target_dir = "img/receipts/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Generate unique filename to avoid overwriting
    $file_extension = pathinfo($screenshot, PATHINFO_EXTENSION);
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;

    if(move_uploaded_file($temp_name, $target_file)) {
        $query = "SELECT id FROM registration WHERE emailid = (SELECT email FROM userregistration WHERE id=?) ORDER BY id DESC LIMIT 1";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->bind_result($regId);
        if($stmt->fetch()) {
            $stmt->close();
            
            $updateQuery = "UPDATE registration SET payment_status = 'Verification Pending', transaction_id = ?, payment_screenshot = ?, payment_date = NOW() WHERE id = ?";
            $upStmt = $mysqli->prepare($updateQuery);
            $upStmt->bind_param('ssi', $transaction_id, $new_filename, $regId);
            if($upStmt->execute()) {
                $msg = "Payment details submitted successfully. Waiting for admin verification.";
            } else {
                $msg = "Error updating payment details.";
            }
            $upStmt->close();
        } else {
            $stmt->close();
            $msg = "No room booking found.";
        }
    } else {
        $msg = "Failed to upload screenshot.";
    }
}

// Fetch payment details
$feespm = 0;
$payment_status = 'Pending';
$payment_date = '';
$roomno = '';

$query = "SELECT roomno, feespm, payment_status, payment_date FROM registration WHERE emailid = (SELECT email FROM userregistration WHERE id=?) ORDER BY id DESC LIMIT 1";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->bind_result($roomno, $feespm, $payment_status, $payment_date);
$hasBooking = $stmt->fetch();
$stmt->close();

?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="Student Payment">
	<meta name="author" content="">
	<meta name="theme-color" content="#4f46e5">
	
	<title>Payments | Hostel Management</title>
	
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/modern.css">
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col">
	<?php include("includes/header.php");?>

	<div class="ts-main-content flex-1 flex">
		<?php include("includes/sidebar.php");?>
		
		<div class="content-wrapper w-full lg:ml-64 pt-16 transition-all duration-300">
			<div class="container mx-auto px-4 py-8">

				<div class="flex items-center justify-between mb-8">
					<div>
						<h2 class="text-3xl font-bold text-slate-800 tracking-tight">Payments</h2>
						<p class="text-slate-500 mt-1">Manage your room rent payments.</p>
					</div>
				</div>

                <?php if($msg) { ?>
                    <div class="mb-6 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-xl relative" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline"><?php echo htmlentities($msg); ?></span>
                    </div>
                <?php } ?>

                <?php if($hasBooking) { ?>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Payment Summary -->
                        <div class="glass-card rounded-2xl shadow-lg overflow-hidden group">
                            <div class="p-6 bg-gradient-to-br from-indigo-500 to-purple-600 relative overflow-hidden">
                                <div class="absolute -right-4 -top-4 w-32 h-32 rounded-full bg-white/10 blur-xl"></div>
                                <h3 class="text-white text-xl font-semibold relative z-10 flex items-center gap-2">
                                    <i class="fa fa-file-text-o"></i> Payment Summary
                                </h3>
                            </div>
                            <div class="p-8 space-y-6">
                                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                                    <span class="text-slate-500 font-medium">Room Number</span>
                                    <span class="text-slate-800 font-bold text-lg"><?php echo htmlentities($roomno); ?></span>
                                </div>
                                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                                    <span class="text-slate-500 font-medium">Room Rent Amount</span>
                                    <span class="text-indigo-600 font-bold text-2xl">₹<?php echo htmlentities($feespm); ?></span>
                                </div>
                                <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                                    <span class="text-slate-500 font-medium">Due Date</span>
                                    <span class="text-slate-800 font-medium">5th of every month</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-slate-500 font-medium">Status</span>
                                    <?php if($payment_status == 'Paid') { ?>
                                        <span class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-sm font-bold flex items-center gap-2">
                                            <i class="fa fa-check-circle"></i> Paid
                                        </span>
                                    <?php } elseif($payment_status == 'Verification Pending') { ?>
                                        <span class="bg-amber-100 text-amber-700 px-4 py-1 rounded-full text-sm font-bold flex items-center gap-2">
                                            <i class="fa fa-spinner fa-spin"></i> Verification Pending
                                        </span>
                                    <?php } else { ?>
                                        <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-bold flex items-center gap-2">
                                            <i class="fa fa-clock-o"></i> <?php echo htmlentities($payment_status); ?>
                                        </span>
                                    <?php } ?>
                                </div>
                                <?php if($payment_date) { ?>
                                <div class="flex justify-between items-center pt-2">
                                    <span class="text-slate-400 text-sm">Paid On: <?php echo date('d M Y, h:i A', strtotime($payment_date)); ?></span>
                                </div>
                                <?php } ?>
                            </div>
                        </div>

                        <!-- QR Code Section -->
                        <div class="glass-card rounded-2xl shadow-lg p-8 flex flex-col items-center text-center">
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">Scan to Pay</h3>
                            <p class="text-slate-500 mb-6">Use any UPI App to make the payment</p>
                            
                            <?php 
                            $admin_upi_id = "chittaranjn19@ybl"; // To be replaced by the user's UPI ID
                            $upi_url = "upi://pay?pa={$admin_upi_id}&pn=Hostel&am={$feespm}&cu=INR";
                            $qr_api_url = "https://api.qrserver.com/v1/create-qr-code/?size=256x256&data=" . urlencode($upi_url);
                            ?>

                            <div class="bg-white p-4 rounded-xl shadow-inner border border-slate-200 mb-6 relative group cursor-pointer transition-transform hover:scale-105">
                                <img src="<?php echo $qr_api_url; ?>" alt="UPI QR Code" class="w-64 h-64 object-contain rounded-lg" id="qr-image">
                                
                                <div class="absolute inset-0 bg-black/5 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <i class="fa fa-qrcode text-4xl text-indigo-600/50"></i>
                                </div>
                            </div>
                            
                            <p class="text-lg font-semibold text-slate-800 mb-1">Amount: ₹<?php echo htmlentities($feespm); ?></p>
                            <p class="text-sm font-medium text-slate-500 mb-6">UPI ID: <?php echo $admin_upi_id; ?></p>

                            <div class="flex gap-4 mb-8 text-2xl text-slate-400">
                                <i class="fa fa-google-wallet hover:text-blue-500 transition-colors" title="Google Pay"></i>
                                <i class="fa fa-mobile hover:text-indigo-500 transition-colors" title="PhonePe"></i>
                                <i class="fa fa-inr hover:text-sky-500 transition-colors" title="Paytm"></i>
                                <i class="fa fa-bank hover:text-green-500 transition-colors" title="UPI"></i>
                            </div>

                            <?php if($payment_status == 'Pending' || $payment_status == 'Rejected') { ?>
                                <form method="post" enctype="multipart/form-data" class="w-full text-left bg-slate-50 p-6 rounded-xl border border-slate-200">
                                    <h4 class="font-semibold text-slate-800 mb-4 border-b border-slate-200 pb-2">Payment Confirmation</h4>
                                    
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Transaction ID (UTR)</label>
                                        <input type="text" name="transaction_id" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none" placeholder="e.g. 123456789012">
                                    </div>
                                    
                                    <div class="mb-6">
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Payment Screenshot</label>
                                        <input type="file" name="payment_screenshot" accept="image/*" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all outline-none bg-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                    </div>
                                    
                                    <button type="submit" name="submit_payment" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold py-3 px-6 rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 flex items-center justify-center gap-2">
                                        <i class="fa fa-check"></i> I Have Paid
                                    </button>
                                </form>
                            <?php } elseif($payment_status == 'Verification Pending') { ?>
                                <div class="w-full bg-amber-50 border-2 border-amber-200 text-amber-700 font-bold py-3 px-6 rounded-xl flex items-center justify-center gap-2">
                                    <i class="fa fa-hourglass-half"></i> Verification Pending
                                </div>
                            <?php } else { ?>
                                <button onclick="window.print()" class="w-full bg-white border-2 border-indigo-500 text-indigo-600 font-bold py-3 px-6 rounded-xl shadow-sm hover:bg-indigo-50 transition-all flex items-center justify-center gap-2">
                                    <i class="fa fa-download"></i> Download Receipt
                                </button>
                            <?php } ?>
                        </div>

                    </div>
                <?php } else { ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-12 text-center">
                        <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                            <i class="fa fa-bed text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-2">No Active Booking</h3>
                        <p class="text-slate-500 mb-6">You need to book a room first to see payment details.</p>
                        <a href="book-hostel.php" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fa fa-arrow-right"></i> Go to Room Booking
                        </a>
                    </div>
                <?php } ?>

			</div>
		</div>
	</div>

	<script src="js/jquery.min.js"></script>
	<script>
		document.querySelector('.menu-btn').addEventListener('click', function() {
			document.querySelector('.ts-sidebar').classList.toggle('-translate-x-full');
		});
	</script>
</body>
</html>
