<?php

namespace App\Orders\Read\Query;

/** Read DTO shaped for the screen, not for the business rules. */
final readonly class OrderSummaryView implements \JsonSerializable
{
    public function __construct(
        public string $orderId,
        public ?string $customerName,
        public int $itemsCount,
        public string $total,
        public string $statusLabel,
        public ?string $trackingNumber,
        public string $placedAt,
    ) {}

    public static function fromRow(object $row): self
    {
        return new self(
            $row->order_id,
            $row->customer_name,
            (int) $row->items_count,
            number_format($row->total_in_cents / 100, 2, ',', ' ').' zł',
            $row->status_label,
            $row->tracking_number,
            $row->placed_at,
        );
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}
