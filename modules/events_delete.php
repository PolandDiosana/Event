<?php
// Delete Event
require_once '../config/db_connection.php';

$evCode = $_GET['evCode'];

// Get event details first
$sql = "SELECT * FROM events WHERE evCode=$evCode";
$result = mysqli_query($conn, $sql);
$event = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "DELETE FROM events WHERE evCode=$evCode";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: events_view.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Event</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Delete Event</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="events_view.php">View Events</a>
        </nav>
        
        <div class="section">
            <p>Are you sure you want to delete this event?</p>
            <p><strong>Event Code:</strong> <?php echo $event['evCode']; ?></p>
            <p><strong>Event Name:</strong> <?php echo $event['evName']; ?></p>
            
            <form method="POST" class="form">
                <button type="submit" class="btn-danger">Yes, Delete</button>
                <a href="events_view.php" class="btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>

