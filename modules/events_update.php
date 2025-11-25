<?php
// Update Event
require_once '../config/db_connection.php';

$message = '';

// Get event to update
$evCode = $_GET['evCode'];
$sql = "SELECT * FROM events WHERE evCode=$evCode";
$result = mysqli_query($conn, $sql);
$event = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $evCode = $_POST['evCode'];
    $evName = $_POST['evName'];
    $evDate = $_POST['evDate'];
    $evVenue = $_POST['evVenue'];
    $evRFee = $_POST['evRFee'];
    
    $sql = "UPDATE events SET evName='$evName', evDate='$evDate', evVenue='$evVenue', evRFee=$evRFee WHERE evCode=$evCode";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Event updated successfully!";
        header("Location: events_view.php");
        exit;
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Update Event</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Update Event</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="events_view.php">View Events</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="section">
            <form method="POST" class="form">
                <input type="hidden" name="evCode" value="<?php echo $event['evCode']; ?>">
                <input type="text" name="evName" value="<?php echo $event['evName']; ?>" required>
                <input type="date" name="evDate" value="<?php echo $event['evDate']; ?>" required>
                <input type="text" name="evVenue" value="<?php echo $event['evVenue']; ?>" required>
                <input type="number" name="evRFee" step="0.01" value="<?php echo $event['evRFee']; ?>" required>
                <button type="submit">Update Event</button>
                <a href="events_view.php" class="btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>

