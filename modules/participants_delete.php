<?php
// Delete Participant
require_once '../config/db_connection.php';

$partID = $_GET['partID'];

// Get participant details first
$sql = "SELECT * FROM participants WHERE partID=$partID";
$result = mysqli_query($conn, $sql);
$participant = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "DELETE FROM participants WHERE partID=$partID";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: participants_view.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Participant</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Delete Participant</h1>
        <nav>
            <a href="../index.php">Home</a> | 
            <a href="participants_view.php">View Participants</a>
        </nav>
        
        <div class="section">
            <p>Are you sure you want to delete this participant?</p>
            <p><strong>Participant ID:</strong> <?php echo $participant['partID']; ?></p>
            <p><strong>Name:</strong> <?php echo $participant['partFName'] . ' ' . $participant['partLName']; ?></p>
            
            <form method="POST" class="form">
                <button type="submit" class="btn-danger">Yes, Delete</button>
                <a href="participants_view.php" class="btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>

