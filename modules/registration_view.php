<?php
// View Registrations
require_once '../config/db_connection.php';

$sql = "SELECT r.*, p.partFName, p.partLName, e.evName 
        FROM registration r
        JOIN participants p ON r.partID = p.partID
        JOIN events e ON p.evCode = e.evCode
        ORDER BY r.regDate DESC, r.regCode DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Registrations</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>View Registrations</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="registration_add.php">Register Participant</a>
        </nav>
        
        <div class="section">
            <h2>Registration Records (Latest to Oldest)</h2>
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
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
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

