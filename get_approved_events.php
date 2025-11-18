<?php
require_once 'event_controller.php';

header('Content-Type: application/json');

$eventC = new EventC();
$events = $eventC->getApprovedEvents();

$eventsArray = [];
foreach ($events as $event) {
    $eventsArray[] = [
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
    ];
}

echo json_encode($eventsArray);
?>
