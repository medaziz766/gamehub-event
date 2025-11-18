<?php
require_once 'event_controller.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve'])) {
    $eventC = new EventC();
    $eventC->approveEvent($_POST['idEvent']);
    header('Location: admindashboard.html?approved=1');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reject'])) {
    $eventC = new EventC();
    $eventC->rejectEvent($_POST['idEvent']);
    header('Location: admindashboard.html?rejected=1');
    exit;
}
?>
