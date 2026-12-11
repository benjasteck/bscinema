<?php

class EventsController
{
    private $eventRepository;

    public function __construct($eventRepository)
    {
        $this->eventRepository = $eventRepository;
    }

    public function index()
    {
        $events = $this->eventRepository->getAllEvents();

        $prepared = [];
        foreach ($events as $event) {
            $timeline = $this->eventRepository->getEventTimeline($event->getEventId());
            $event->setTimeline($timeline);
            $prepared[] = $event;
        }

        return [
            'events' => $prepared
        ];
    }
}
