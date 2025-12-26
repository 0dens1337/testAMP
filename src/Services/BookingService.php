<?php

namespace Services;

use Illuminate\Database\Capsule\Manager as DB;
use Models\Booking;
use Models\Event;

class BookingService
{
    public function reserve(int $eventId, string $userId): array
    {
        return DB::connection()->transaction(function () use ($eventId, $userId) {

            $event = Event::query()
                ->whereKey($eventId)
                ->lockForUpdate()
                ->first();

            if (!$event) {
                return $this->fail(404, 'Event not found');
            }

            $already = Booking::query()
                ->where('event_id', $eventId)
                ->where('user_id', $userId)
                ->exists();

            if ($already) {
                return $this->fail(409, 'Already reserved for this event');
            }

            $booked = Booking::query()
                ->where('event_id', $eventId)
                ->count();

            if ($booked >= (int)$event->total_seats) {
                return $this->fail(409, 'No seats available');
            }

            $booking = Booking::query()->create([
                'event_id' => $eventId,
                'user_id'  => $userId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return [
                'status' => 201,
                'body' => [
                    'ok' => true,
                    'booking' => [
                        'id' => (int)$booking->id,
                        'event_id' => $eventId,
                        'user_id' => $userId,
                        'created_at' => $booking->created_at,
                    ],
                ],
            ];
        });
    }

    private function fail(int $status, string $message): array
    {
        return ['status' => $status, 'body' => ['error' => $message]];
    }
}
