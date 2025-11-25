<?php
// Register Participant
require_once '../config/db_connection.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $partID = $_POST['partID'];
    $regDate = $_POST['regDate'];
    $regPMode = $_POST['regPMode'];
    
    // Get participant and event to calculate fee
    $sql = "SELECT p.*, e.evRFee FROM participants p JOIN events e ON p.evCode = e.evCode WHERE p.partID = $partID";
    $result = mysqli_query($conn, $sql);
    $participant = mysqli_fetch_assoc($result);
    
    if ($participant) {
        // Calculate fee: evRFee - (evRFee * partDRate / 100)
        $evRFee = $participant['evRFee'];
        $discount = ($evRFee * $participant['partDRate']) / 100;
        $regFPaid = $evRFee - $discount;
        
        $sql = "INSERT INTO registration (partID, regDate, regFPaid, regPMode) VALUES ($partID, '$regDate', $regFPaid, '$regPMode')";
        
        if (mysqli_query($conn, $sql)) {
            $message = "Registered successfully! Fee Paid: Php " . number_format($regFPaid, 2);
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    } else {
        $message = "Participant not found!";
    }
}

// Get all participants
$sql = "SELECT p.*, e.evName FROM participants p LEFT JOIN events e ON p.evCode = e.evCode ORDER BY p.partID";
$result_participants = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register Participant</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Register Participant</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="registration_view.php">View Registrations</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="section">
            <form method="POST" class="form">
                <select name="partID" required>
                    <option value="">Select Participant</option>
                    <?php while ($p = mysqli_fetch_assoc($result_participants)): ?>
                        <option value="<?php echo $p['partID']; ?>">
                            <?php echo $p['partID'] . ' - ' . $p['partFName'] . ' ' . $p['partLName'] . ' (' . $p['evName'] . ')'; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <input type="date" name="regDate" value="<?php echo date('Y-m-d'); ?>" required>
                <select name="regPMode" required>
                    <option value="">Payment Mode</option>
                    <option value="Card">Card</option>
                    <option value="Cash">Cash</option>
                </select>
                <button type="submit">Register</button>
            </form>
        </div>
    </div>
</body>
</html>

