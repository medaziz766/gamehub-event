<?php
class Event
{
    private ?int $idEvent = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?string $eventType = null;
    private ?string $platform = null;
    private ?string $location = null;
    private ?string $startDate = null;
    private ?string $endDate = null;
    private ?float $ticketPrice = null;
    private ?int $availability = null;
    private ?string $status = null;
    private ?float $prizePool = null;
    private ?string $imageURL = null;

    public function __construct($id = null, $t, $d, $et, $p, $l, $sd, $ed, $tp, $a, $s, $pp, $iu)
    {
        $this->idEvent = $id;
        $this->title = $t;
        $this->description = $d;
        $this->eventType = $et;
        $this->platform = $p;
        $this->location = $l;
        $this->startDate = $sd;
        $this->endDate = $ed;
        $this->ticketPrice = $tp;
        $this->availability = $a;
        $this->status = $s;
        $this->prizePool = $pp;
        $this->imageURL = $iu;
    }

    public function getIdEvent()
    {
        return $this->idEvent;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }

    public function getEventType()
    {
        return $this->eventType;
    }

    public function setEventType($eventType)
    {
        $this->eventType = $eventType;
        return $this;
    }

    public function getPlatform()
    {
        return $this->platform;
    }

    public function setPlatform($platform)
    {
        $this->platform = $platform;
        return $this;
    }

    public function getLocation()
    {
        return $this->location;
    }

    public function setLocation($location)
    {
        $this->location = $location;
        return $this;
    }

    public function getStartDate()
    {
        return $this->startDate;
    }

    public function setStartDate($startDate)
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getEndDate()
    {
        return $this->endDate;
    }

    public function setEndDate($endDate)
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function getTicketPrice()
    {
        return $this->ticketPrice;
    }

    public function setTicketPrice($ticketPrice)
    {
        $this->ticketPrice = $ticketPrice;
        return $this;
    }

    public function getAvailability()
    {
        return $this->availability;
    }

    public function setAvailability($availability)
    {
        $this->availability = $availability;
        return $this;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setStatus($status)
    {
        $this->status = $status;
        return $this;
    }

    public function getPrizePool()
    {
        return $this->prizePool;
    }

    public function setPrizePool($prizePool)
    {
        $this->prizePool = $prizePool;
        return $this;
    }

    public function getImageURL()
    {
        return $this->imageURL;
    }

    public function setImageURL($imageURL)
    {
        $this->imageURL = $imageURL;
        return $this;
    }
}
