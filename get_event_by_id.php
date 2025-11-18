<?php
require_once 'event_controller.php';

header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $eventC = new EventC();
    $event = $eventC->getEventById($_GET['id']);

    if ($event) {
        echo json_encode([
            'idEvent' => $event['idEvent'],
            'title' => $event['title'],
            'description' => $event['description'],
            'eventType' => $event['eventType'],
            'platform' => $event['platform'],
            'location' => $event['location'],
            'startDate' => $event['startDate'],
            'endDate' => $event['endDate'],
            'ticketPrice' => $event['ticketPrice'],
            'availability' => $event['availability'],
            'status' => $event['status'],
            'prizePool' => $event['prizePool'],
            'imageURL' => $event['imageURL']
        ]);
    } else {
        echo json_encode(['error' => 'Event not found']);
    }
} else {
    echo json_encode(['error' => 'No event ID provided']);
}
?>
