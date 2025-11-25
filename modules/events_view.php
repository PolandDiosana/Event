<?php
// View Events
require_once '../config/db_connection.php';

$sql = "SELECT * FROM events ORDER BY evCode";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Events</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>View Events</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="events_add.php">Add Event</a>
        </nav>
        
        <div class="section">
            <h2>All Events</h2>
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
                                <a href="events_update.php?evCode=<?php echo $row['evCode']; ?>">Edit</a> | 
                                <a href="events_delete.php?evCode=<?php echo $row['evCode']; ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

