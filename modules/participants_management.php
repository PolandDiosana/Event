<?php
// Participants Management - All CRUD in one page
require_once '../config/db_connection.php';

$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    // ADD
    if ($action == 'add') {
        $evCode = $_POST['evCode'];
        $partFName = $_POST['partFName'];
        $partLName = $_POST['partLName'];
        $partDRate = $_POST['partDRate'];
        $sql = "INSERT INTO participants (evCode, partFName, partLName, partDRate) VALUES ($evCode, '$partFName', '$partLName', $partDRate)";
        if (mysqli_query($conn, $sql)) {
            $message = "Participant added!";
        }
    }
    
    // UPDATE
    if ($action == 'update') {
        $partID = $_POST['partID'];
        $evCode = $_POST['evCode'];
        $partFName = $_POST['partFName'];
        $partLName = $_POST['partLName'];
        $partDRate = $_POST['partDRate'];
        $sql = "UPDATE participants SET evCode=$evCode, partFName='$partFName', partLName='$partLName', partDRate=$partDRate WHERE partID=$partID";
        if (mysqli_query($conn, $sql)) {
            $message = "Participant updated!";
        }
    }
    
    // DELETE
    if ($action == 'delete') {
        $partID = $_POST['partID'];
        $sql = "DELETE FROM participants WHERE partID=$partID";
        if (mysqli_query($conn, $sql)) {
            $message = "Participant deleted!";
        }
    }
}

// Get participant to edit
$editParticipant = null;
if (isset($_GET['edit'])) {
    $partID = $_GET['edit'];
    $sql = "SELECT * FROM participants WHERE partID=$partID";
    $result = mysqli_query($conn, $sql);
    $editParticipant = mysqli_fetch_assoc($result);
}

// Get all events for dropdown
$sql_events = "SELECT * FROM events ORDER BY evCode";
$result_events = mysqli_query($conn, $sql_events);

// Get all participants
$sql = "SELECT p.*, e.evName FROM participants p LEFT JOIN events e ON p.evCode = e.evCode ORDER BY p.partID";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Participants Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Participants Management</h1>
        <nav>
            <a href="../index.php">Home</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <!-- ADD/UPDATE FORM -->
        <div class="section">
            <h2><?php echo $editParticipant ? 'Update Participant' : 'Add Participant'; ?></h2>
            <form method="POST" class="form">
                <input type="hidden" name="action" value="<?php echo $editParticipant ? 'update' : 'add'; ?>">
                <?php if ($editParticipant): ?>
                    <input type="hidden" name="partID" value="<?php echo $editParticipant['partID']; ?>">
                <?php endif; ?>
                <select name="evCode" required>
                    <option value="">Select Event</option>
                    <?php 
                    mysqli_data_seek($result_events, 0);
                    while ($event = mysqli_fetch_assoc($result_events)): 
                    ?>
                        <option value="<?php echo $event['evCode']; ?>" <?php echo ($editParticipant && $event['evCode'] == $editParticipant['evCode']) ? 'selected' : ''; ?>>
                            <?php echo $event['evCode'] . ' - ' . $event['evName']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="partFName" placeholder="First Name" value="<?php echo $editParticipant ? $editParticipant['partFName'] : ''; ?>" required>
                <input type="text" name="partLName" placeholder="Last Name" value="<?php echo $editParticipant ? $editParticipant['partLName'] : ''; ?>" required>
                <input type="number" name="partDRate" step="0.01" placeholder="Discount Rate (%)" value="<?php echo $editParticipant ? $editParticipant['partDRate'] : ''; ?>" required>
                <button type="submit"><?php echo $editParticipant ? 'Update' : 'Add'; ?> Participant</button>
                <?php if ($editParticipant): ?>
                    <a href="participants_management.php" class="btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- VIEW ALL PARTICIPANTS -->
        <div class="section">
            <h2>View All Participants</h2>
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
                                <a href="?edit=<?php echo $row['partID']; ?>">Edit</a> | 
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="partID" value="<?php echo $row['partID']; ?>">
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

