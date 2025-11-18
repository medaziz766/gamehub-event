<?php
require_once 'config.php';
require_once 'event_model.php';
require_once 'event_controller.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $status = isset($_GET['admin']) && $_GET['admin'] == '1' ? 'upcoming' : 'pending';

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
        $status,
        $_POST['prizePool'],
        $_POST['imageURL']
    );

    $eventC = new EventC();
    try {
        $eventC->addEvent($event);
        // Redirect back to addevent.html with success message
        $redirect = isset($_GET['admin']) && $_GET['admin'] == '1' ? 'admin_addevent.html?success=1' : 'addevent.html?success=1';
        header('Location: ' . $redirect);
        exit;
    } catch (Exception $e) {
        echo "Error creating event: " . $e->getMessage();
        exit;
    }
}
?>
