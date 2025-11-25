<?php
// Event Management - All CRUD in one page
require_once '../config/db_connection.php';

$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    // ADD
    if ($action == 'add') {
        $evName = $_POST['evName'];
        $evDate = $_POST['evDate'];
        $evVenue = $_POST['evVenue'];
        $evRFee = $_POST['evRFee'];
        $sql = "INSERT INTO events (evName, evDate, evVenue, evRFee) VALUES ('$evName', '$evDate', '$evVenue', $evRFee)";
        if (mysqli_query($conn, $sql)) {
            $message = "Event added!";
        }
    }
    
    // UPDATE
    if ($action == 'update') {
        $evCode = $_POST['evCode'];
        $evName = $_POST['evName'];
        $evDate = $_POST['evDate'];
        $evVenue = $_POST['evVenue'];
        $evRFee = $_POST['evRFee'];
        $sql = "UPDATE events SET evName='$evName', evDate='$evDate', evVenue='$evVenue', evRFee=$evRFee WHERE evCode=$evCode";
        if (mysqli_query($conn, $sql)) {
            $message = "Event updated!";
        }
    }
    
    // DELETE
    if ($action == 'delete') {
        $evCode = $_POST['evCode'];
        $sql = "DELETE FROM events WHERE evCode=$evCode";
        if (mysqli_query($conn, $sql)) {
            $message = "Event deleted!";
        }
    }
}

// Get event to edit
$editEvent = null;
if (isset($_GET['edit'])) {
    $evCode = $_GET['edit'];
    $sql = "SELECT * FROM events WHERE evCode=$evCode";
    $result = mysqli_query($conn, $sql);
    $editEvent = mysqli_fetch_assoc($result);
}

// Get all events
$sql = "SELECT * FROM events ORDER BY evCode";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Event Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Event Management</h1>
        <nav>
            <a href="../index.php">Home</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <!-- ADD/UPDATE FORM -->
        <div class="section">
            <h2><?php echo $editEvent ? 'Update Event' : 'Add Event'; ?></h2>
            <form method="POST" class="form">
                <input type="hidden" name="action" value="<?php echo $editEvent ? 'update' : 'add'; ?>">
                <?php if ($editEvent): ?>
                    <input type="hidden" name="evCode" value="<?php echo $editEvent['evCode']; ?>">
                <?php endif; ?>
                <input type="text" name="evName" placeholder="Event Name" value="<?php echo $editEvent ? $editEvent['evName'] : ''; ?>" required>
                <input type="date" name="evDate" value="<?php echo $editEvent ? $editEvent['evDate'] : ''; ?>" required>
                <input type="text" name="evVenue" placeholder="Venue" value="<?php echo $editEvent ? $editEvent['evVenue'] : ''; ?>" required>
                <input type="number" name="evRFee" step="0.01" placeholder="Registration Fee" value="<?php echo $editEvent ? $editEvent['evRFee'] : ''; ?>" required>
                <button type="submit"><?php echo $editEvent ? 'Update' : 'Add'; ?> Event</button>
                <?php if ($editEvent): ?>
                    <a href="event_management.php" class="btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- VIEW ALL EVENTS -->
        <div class="section">
            <h2>View All Events</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Event Code</th>
                        <th>Event Name</th>
                        <th>Event Date</th>
                        <th>Event Venue</th>
                        <th>Event Fee</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['evCode']; ?></td>
                            <td><?php echo $row['evName']; ?></td>
                            <td><?php echo $row['evDate']; ?></td>
                            <td><?php echo $row['evVenue']; ?></td>
                            <td>Php <?php echo number_format($row['evRFee'], 2); ?></td>
                            <td>
                                <a href="?edit=<?php echo $row['evCode']; ?>">Edit</a> | 
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="evCode" value="<?php echo $row['evCode']; ?>">
                                    <button type="submit" class="btn-link">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

