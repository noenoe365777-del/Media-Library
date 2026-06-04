<?php

namespace App\Modules\Booking\Domain\Entities;

class Booking
{
    public function __construct(
        private ?int $id,
        private int $userId,
        private int $mediaId,
        private string $status
    ) {}

    public static function create(
        int $userId,
        int $mediaId
    ): self {
        return new self(
            null,
            $userId,
            $mediaId,
            'pending'
        );
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getMediaId(): int
    {
        return $this->mediaId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}