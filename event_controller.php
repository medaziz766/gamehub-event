<?php
require_once 'config.php';
class EventC
{
    function addEvent($event)
    {
        $sql = "INSERT INTO events (title, description, eventType, platform, location, startDate, endDate, ticketPrice, availability, status, prizePool, imageURL)
                VALUES (:title, :description, :eventType, :platform, :location, :startDate, :endDate, :ticketPrice, :availability, :status, :prizePool, :imageURL)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $event->getTitle(),
                'description' => $event->getDescription(),
                'eventType' => $event->getEventType(),
                'platform' => $event->getPlatform(),
                'location' => $event->getLocation(),
                'startDate' => $event->getStartDate(),
                'endDate' => $event->getEndDate(),
                'ticketPrice' => $event->getTicketPrice(),
                'availability' => $event->getAvailability(),
                'status' => $event->getStatus(),
                'prizePool' => $event->getPrizePool(),
                'imageURL' => $event->getImageURL(),
            ]);
        } catch (Exception $e) {
            echo 'Error: '. $e->getMessage();
        }
    }

    function updateEvent($event, $id)
    {
        try {
            $db = config::getConnexion();
            $query = $db->prepare(
                'UPDATE events SET
                title = :title,
                description = :description,
                eventType = :eventType,
                platform = :platform,
                location = :location,
                startDate = :startDate,
                endDate = :endDate,
                ticketPrice = :ticketPrice,
                availability = :availability,
                status = :status,
                prizePool = :prizePool,
                imageURL = :imageURL
                WHERE idEvent = :id'
            );
            $query->execute([
                'id' => $id,
                'title' => $event->getTitle(),
                'description' => $event->getDescription(),
                'eventType' => $event->getEventType(),
                'platform' => $event->getPlatform(),
                'location' => $event->getLocation(),
                'startDate' => $event->getStartDate(),
                'endDate' => $event->getEndDate(),
                'ticketPrice' => $event->getTicketPrice(),
                'availability' => $event->getAvailability(),
                'status' => $event->getStatus(),
                'prizePool' => $event->getPrizePool(),
                'imageURL' => $event->getImageURL(),
            ]);
            echo $query->rowCount(). " records UPDATED successfully <br>";
        } catch (PDOException $e) {
            $e->getMessage();
        }
    }

    function getApprovedEvents()
    {
        $sql = "SELECT * FROM events WHERE status = 'upcoming' ORDER BY startDate DESC";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Error: '. $e->getMessage());
        }
    }

    function getEvents()
    {
        $sql = "SELECT * FROM events ORDER BY startDate DESC";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Error: '. $e->getMessage());
        }
    }

    function getEventById($id)
    {
        $sql = "SELECT * FROM events WHERE idEvent = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Error: '. $e->getMessage());
        }
    }

    function getPendingEvents()
    {
        $sql = "SELECT * FROM events WHERE status = 'pending' ORDER BY startDate DESC";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Error: '. $e->getMessage());
        }
    }

    function approveEvent($id)
    {
        try {
            $db = config::getConnexion();
            $query = $db->prepare('UPDATE events SET status = "upcoming" WHERE idEvent = :id');
            $query->execute(['id' => $id]);
            echo $query->rowCount(). " event approved successfully <br>";
        } catch (PDOException $e) {
            echo 'Error: '. $e->getMessage();
        }
    }

    function rejectEvent($id)
    {
        try {
            $db = config::getConnexion();
            $query = $db->prepare('UPDATE events SET status = "cancelled" WHERE idEvent = :id');
            $query->execute(['id' => $id]);
            echo $query->rowCount(). " event rejected successfully <br>";
        } catch (PDOException $e) {
            echo 'Error: '. $e->getMessage();
        }
    }

    function deleteEvent($id)
    {
        try {
            $db = config::getConnexion();
            $query = $db->prepare('DELETE FROM events WHERE idEvent = :id');
            $query->execute(['id' => $id]);
            echo $query->rowCount(). " event deleted successfully <br>";
        } catch (PDOException $e) {
            echo 'Error: '. $e->getMessage();
        }
    }
}
