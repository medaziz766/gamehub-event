<?php
require_once 'config.php';
require_once 'event_controller.php';

if (isset($_GET['id'])) {
    $eventC = new EventC();
    $eventC->deleteEvent($_GET['id']);

    // Redirect back to admindashboard.html with success message
    header('Location: admindashboard.html?success=1');
    exit;
}
