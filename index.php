<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Events Registration System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Events Registration System</h1>
        
        <div class="nav-grid">
            <!-- Events Management -->
            <div class="nav-card">
                <h2>1. Events Management</h2>
                <ul class="features">
                    <li><a href="modules/events_add.php">Add Event</a></li>
                    <li><a href="modules/events_view.php">View Events</a></li>
                    <li><a href="modules/events_update.php?evCode=1">Update Event</a></li>
                    <li><a href="modules/events_delete.php?evCode=1">Delete Event</a></li>
                </ul>
            </div>
            
            <!-- Participants Management -->
            <div class="nav-card">
                <h2>2. Participants Management</h2>
                <ul class="features">
                    <li><a href="modules/participants_add.php">Add Participant</a></li>
                    <li><a href="modules/participants_view.php">View Participants</a></li>
                    <li><a href="modules/participants_update.php?partID=1">Update Participant</a></li>
                    <li><a href="modules/participants_delete.php?partID=1">Delete Participant</a></li>
                </ul>
            </div>
            
            <!-- Participant Registration -->
            <div class="nav-card">
                <h2>3. Participant Registration</h2>
                <ul class="features">
                    <li><a href="modules/registration_add.php">Register Participant</a></li>
                    <li><a href="modules/registration_view.php">View Registrations</a></li>
                </ul>
            </div>
            
            <!-- Events Registration Monitoring -->
            <div class="nav-card">
                <h2>4. Events Registration Monitoring</h2>
                <ul class="features">
                    <li><a href="modules/monitoring_view.php">View Monitoring</a></li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
