<?php
// View Participants
require_once '../config/db_connection.php';

$sql = "SELECT p.*, e.evName FROM participants p LEFT JOIN events e ON p.evCode = e.evCode ORDER BY p.partID";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Participants</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>View Participants</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="participants_add.php">Add Participant</a>
        </nav>
        
        <div class="section">
            <h2>All Participants</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Participant ID</th>
                        <th>Event Code</th>
                        <th>Event Name</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Discount Rate (%)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['partID']; ?></td>
                            <td><?php echo $row['evCode']; ?></td>
                            <td><?php echo $row['evName']; ?></td>
                            <td><?php echo $row['partFName']; ?></td>
                            <td><?php echo $row['partLName']; ?></td>
                            <td><?php echo number_format($row['partDRate'], 2); ?>%</td>
                            <td>
                                <a href="participants_update.php?partID=<?php echo $row['partID']; ?>">Edit</a> | 
                                <a href="participants_delete.php?partID=<?php echo $row['partID']; ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

