<?php

declare(strict_types=1);

class Transaction
{
    public function __construct(
        private string $id,
        private string $type,
        private float $amount
    ) {
    }

    public function process(): bool
    {
        return match ($this->type) {
            'deposit' => $this->deposit(),
            'withdraw' => $this->withdraw(),
            default => false,
        };
    }

    private function deposit(): bool
    {
        $_SESSION['balance'] += $this->amount;

        return true;
    }

    private function withdraw(): bool
    {
        if ($this->amount > $_SESSION['balance']) {
            return false;
        }

        $_SESSION['balance'] -= $this->amount;

        return true;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }
}