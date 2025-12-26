<?php

namespace Controllers;

use Services\BookingService;

class BookingController
{
    public function __construct(
        private BookingService $service
    ) {}

    public function reserve(array $payload): array
    {
        $eventId = $payload['event_id'] ?? null;
        $userId  = $payload['user_id'] ?? null;

        if (!is_int($eventId) && !(is_string($eventId) && ctype_digit($eventId))) {
            return ['status' => 422, 'body' => ['error' => 'event_id must be integer']];
        }
        $eventId = (int)$eventId;

        if (!is_string($userId) || trim($userId) === '') {
            return ['status' => 422, 'body' => ['error' => 'user_id must be non-empty string']];
        }
        $userId = trim($userId);

        return $this->service->reserve($eventId, $userId);
    }
}