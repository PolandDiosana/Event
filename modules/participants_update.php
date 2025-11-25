<?php
// Update Participant
require_once '../config/db_connection.php';

$message = '';

// Get participant to update
$partID = $_GET['partID'];
$sql = "SELECT * FROM participants WHERE partID=$partID";
$result = mysqli_query($conn, $sql);
$participant = mysqli_fetch_assoc($result);

// Get all events for dropdown
$sql_events = "SELECT * FROM events ORDER BY evCode";
$result_events = mysqli_query($conn, $sql_events);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $partID = $_POST['partID'];
    $evCode = $_POST['evCode'];
    $partFName = $_POST['partFName'];
    $partLName = $_POST['partLName'];
    $partDRate = $_POST['partDRate'];
    
    $sql = "UPDATE participants SET evCode=$evCode, partFName='$partFName', partLName='$partLName', partDRate=$partDRate WHERE partID=$partID";
    
    if (mysqli_query($conn, $sql)) {
        $message = "Participant updated successfully!";
        header("Location: participants_view.php");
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
    <title>Update Participant</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Update Participant</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="participants_view.php">View Participants</a>
        </nav>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="section">
            <form method="POST" class="form">
                <input type="hidden" name="partID" value="<?php echo $participant['partID']; ?>">
                <select name="evCode" required>
                    <option value="">Select Event</option>
                    <?php 
                    mysqli_data_seek($result_events, 0);
                    while ($event = mysqli_fetch_assoc($result_events)): 
                    ?>
                        <option value="<?php echo $event['evCode']; ?>" <?php echo ($event['evCode'] == $participant['evCode']) ? 'selected' : ''; ?>>
                            <?php echo $event['evCode'] . ' - ' . $event['evName']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="partFName" value="<?php echo $participant['partFName']; ?>" required>
                <input type="text" name="partLName" value="<?php echo $participant['partLName']; ?>" required>
                <input type="number" name="partDRate" step="0.01" value="<?php echo $participant['partDRate']; ?>" required>
                <button type="submit">Update Participant</button>
                <a href="participants_view.php" class="btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>

