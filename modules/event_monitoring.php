<?php
// Event Monitoring - View with filter and aggregates
require_once '../config/db_connection.php';

// Get all events
$sql_events = "SELECT * FROM events ORDER BY evCode";
$result_events = mysqli_query($conn, $sql_events);

// Handle filter
$selectedEvent = isset($_GET['eventName']) ? $_GET['eventName'] : '';

if ($selectedEvent) {
    // Get filtered records
    $sql = "SELECT e.evName, CONCAT(p.partFName, ' ', p.partLName) AS fullName, r.regDate, r.regFPaid
            FROM registration r
            JOIN participants p ON r.partID = p.partID
            JOIN events e ON p.evCode = e.evCode
            WHERE e.evName = '$selectedEvent'
            ORDER BY r.regDate DESC";
    $result = mysqli_query($conn, $sql);
    
    // Get aggregates
    $sql_agg = "SELECT COUNT(*) AS count, SUM(r.regFPaid) AS total, e.evRFee
                FROM registration r
                JOIN participants p ON r.partID = p.partID
                JOIN events e ON p.evCode = e.evCode
                WHERE e.evName = '$selectedEvent'";
    $result_agg = mysqli_query($conn, $sql_agg);
    $agg = mysqli_fetch_assoc($result_agg);
    
    if ($agg) {
        $total_discounts = ($agg['count'] * $agg['evRFee']) - $agg['total'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Event Monitoring</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Event Monitoring</h1>
        <nav>
            <a href="../index.php">Home</a>
        </nav>
        
        <!-- FILTER -->
        <div class="section">
            <h2>Filter by Event Name</h2>
            <form method="GET" class="form">
                <select name="eventName" required>
                    <option value="">-- Select Event --</option>
                    <?php 
                    mysqli_data_seek($result_events, 0);
                    while ($event = mysqli_fetch_assoc($result_events)): 
                    ?>
                        <option value="<?php echo $event['evName']; ?>" <?php echo ($selectedEvent == $event['evName']) ? 'selected' : ''; ?>>
                            <?php echo $event['evName']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit">Filter</button>
                <?php if ($selectedEvent): ?>
                    <a href="event_monitoring.php" class="btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <?php if ($selectedEvent && isset($result)): ?>
            <!-- RESULTS -->
            <div class="section">
                <h2>Results for: <?php echo $selectedEvent; ?></h2>
                
                <!-- TABLE -->
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Event's Name</th>
                            <th>Participant's Full Name</th>
                            <th>Registration Date</th>
                            <th>Registration Fee Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $hasRecords = false;
                        while ($row = mysqli_fetch_assoc($result)): 
                            $hasRecords = true;
                        ?>
                            <tr>
                                <td><?php echo $row['evName']; ?></td>
                                <td><?php echo $row['fullName']; ?></td>
                                <td><?php echo $row['regDate']; ?></td>
                                <td>Php <?php echo number_format($row['regFPaid'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if (!$hasRecords): ?>
                            <tr><td colspan="4" style="text-align:center;">No records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <!-- AGGREGATES -->
                <?php if ($agg && $agg['count'] > 0): ?>
                    <div class="aggregates">
                        <h3>Summary Statistics</h3>
                        <div class="agg-grid">
                            <div class="agg-item">
                                <strong>Number of Records:</strong>
                                <span class="agg-value"><?php echo $agg['count']; ?></span>
                                <small>(using count())</small>
                            </div>
                            <div class="agg-item">
                                <strong>Total Registration Fees Paid:</strong>
                                <span class="agg-value">Php <?php echo number_format($agg['total'], 2); ?></span>
                                <small>(using sum())</small>
                            </div>
                            <div class="agg-item">
                                <strong>Total Amount of Discounts:</strong>
                                <span class="agg-value">Php <?php echo number_format($total_discounts, 2); ?></span>
                                <small>(count × evRFee - sum)</small>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="message">Select an event to view records.</div>
        <?php endif; ?>
    </div>
</body>
</html>

