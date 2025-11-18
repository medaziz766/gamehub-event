<?php
require_once 'config.php';
require_once 'event_model.php';
require_once 'event_controller.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $event = new Event(
        null,
        $_POST['title'],
        $_POST['description'],
        $_POST['eventType'],
        $_POST['platform'],
        $_POST['location'],
        $_POST['startDate'],
        $_POST['endDate'],
        $_POST['ticketPrice'],
        $_POST['availability'],
        $_POST['status'],
        $_POST['prizePool'],
        $_POST['imageURL']
    );

    $eventC = new EventC();
    $eventC->updateEvent($event, $_POST['idEvent']);

    // Redirect back to admindashboard.html with success message
    header('Location: admindashboard.html?success=1');
    exit;
}
