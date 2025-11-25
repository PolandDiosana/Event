<?php
// Add Event
require_once '../config/db_connection.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $evName = $_POST['evName'];
    $evDate = $_POST['evDate'];
    $evVenue = $_POST['evVenue'];
    $evRFee = $_POST['evRFee'];
    
    $sql = "INSERT INTO events (evName, evDate, evVenue, evRFee) VALUES ('$evName', '$evDate', '$evVenue', $evRFee)";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Event added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Event</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Add Event</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="events_view.php">View Events</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="section">
            <form method="POST" class="form">
                <input type="text" name="evName" placeholder="Event Name" required>
                <input type="date" name="evDate" required>
                <input type="text" name="evVenue" placeholder="Venue" required>
                <input type="number" name="evRFee" step="0.01" placeholder="Registration Fee" required>
                <button type="submit">Add Event</button>
            </form>
        </div>
    </div>
</body>
</html>

