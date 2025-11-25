<?php
// Participants Registration - Add and View in one page
require_once '../config/db_connection.php';

$message = '';

// Handle registration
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
            $message = "Registered! Fee Paid: Php " . number_format($regFPaid, 2);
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

// Get all registrations (latest first)
$sql = "SELECT r.*, p.partFName, p.partLName, e.evName 
        FROM registration r
        JOIN participants p ON r.partID = p.partID
        JOIN events e ON p.evCode = e.evCode
        ORDER BY r.regDate DESC, r.regCode DESC";
$result_registrations = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Participants Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Participants Registration</h1>
        <nav>
            <a href="../index.php">Home</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <!-- REGISTER FORM -->
        <div class="section">
            <h2>Register Participant</h2>
            <form method="POST" class="form">
                <select name="partID" required>
                    <option value="">Select Participant</option>
                    <?php 
                    mysqli_data_seek($result_participants, 0);
                    while ($p = mysqli_fetch_assoc($result_participants)): 
                    ?>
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
        
        <!-- VIEW REGISTRATIONS -->
        <div class="section">
            <h2>View Registration Records (Latest to Oldest)</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Registration Code</th>
                        <th>Participant ID</th>
                        <th>Participant Name</th>
                        <th>Event Name</th>
                        <th>Registration Date</th>
                        <th>Fee Paid</th>
                        <th>Payment Mode</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result_registrations)): ?>
                        <tr>
                            <td><?php echo $row['regCode']; ?></td>
                            <td><?php echo $row['partID']; ?></td>
                            <td><?php echo $row['partFName'] . ' ' . $row['partLName']; ?></td>
                            <td><?php echo $row['evName']; ?></td>
                            <td><?php echo $row['regDate']; ?></td>
                            <td>Php <?php echo number_format($row['regFPaid'], 2); ?></td>
                            <td><?php echo $row['regPMode']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

