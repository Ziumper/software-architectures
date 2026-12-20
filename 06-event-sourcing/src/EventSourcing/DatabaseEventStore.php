<?php

namespace App\EventSourcing;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\UniqueConstraintViolationException;

/** Append-only table. The unique (stream_id, version) index gives optimistic concurrency. */
final class DatabaseEventStore implements EventStore
{
    public function __construct(
        private readonly ConnectionInterface $db,
        private readonly EventSerializer $serializer,
    ) {}

    public function append(string $streamId, int $expectedVersion, array $events): void
    {
        $rows = [];
        foreach ($events as $i => $event) {
            [$name, $payload] = $this->serializer->serialize($event);
            $rows[] = [
                'stream_id' => $streamId,
                'version' => $expectedVersion + $i + 1,
                'event_type' => $name,
                'payload' => $payload,
                'recorded_at' => now(),
            ];
        }

        try {
            $this->db->table('event_store')->insert($rows);
        } catch (UniqueConstraintViolationException) {
            throw new ConcurrencyException($streamId, $expectedVersion);
        }
    }

    public function load(string $streamId, ?\DateTimeImmutable $until = null): array
    {
        return $this->db->table('event_store')
            ->where('stream_id', $streamId)
            ->when($until, fn ($q) => $q->where('recorded_at', '<=', $until))
            ->orderBy('version')
            ->get()
            ->map($this->toStoredEvent(...))
            ->all();
    }

    public function all(): iterable
    {
        foreach ($this->db->table('event_store')->orderBy('id')->lazy() as $row) {
            yield $this->toStoredEvent($row);
        }
    }

    private function toStoredEvent(object $row): StoredEvent
    {
        return new StoredEvent(
            $row->stream_id,
            (int) $row->version,
            $this->serializer->deserialize($row->event_type, $row->payload),
            new \DateTimeImmutable($row->recorded_at),
        );
    }
}
