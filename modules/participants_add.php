<?php
// Add Participant
require_once '../config/db_connection.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $evCode = $_POST['evCode'];
    $partFName = $_POST['partFName'];
    $partLName = $_POST['partLName'];
    $partDRate = $_POST['partDRate'];
    
    $sql = "INSERT INTO participants (evCode, partFName, partLName, partDRate) VALUES ($evCode, '$partFName', '$partLName', $partDRate)";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Participant added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Get all events for dropdown
$sql_events = "SELECT * FROM events ORDER BY evCode";
$result_events = mysqli_query($conn, $sql_events);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Participant</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Add Participant</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="participants_view.php">View Participants</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="section">
            <form method="POST" class="form">
                <select name="evCode" required>
                    <option value="">Select Event</option>
                    <?php while ($event = mysqli_fetch_assoc($result_events)): ?>
                        <option value="<?php echo $event['evCode']; ?>">
                            <?php echo $event['evCode'] . ' - ' . $event['evName']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="partFName" placeholder="First Name" required>
                <input type="text" name="partLName" placeholder="Last Name" required>
                <input type="number" name="partDRate" step="0.01" placeholder="Discount Rate (%)" required>
                <button type="submit">Add Participant</button>
            </form>
        </div>
    </div>
</body>
</html>

