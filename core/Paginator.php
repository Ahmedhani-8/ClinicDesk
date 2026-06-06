<?php
class Paginator
{
    private $total;
    private $perPage;
    private $current;

    public function __construct(int $total, int $perPage, int $current)
    {
        $this->total = $total;
        $this->perPage = $perPage;
        $this->current = $current;
    }

    public function totalPages(): int
    {
        return (int) ceil($this->total / $this->perPage);
    }

    public function hasPrev(): bool
    {
        return $this->current > 1;
    }

    public function hasNext(): bool
    {
        return $this->current < $this->totalPages();
    }

    public function offset(): int
    {
        return max(0, ($this->current - 1) * $this->perPage);
    }

    public function current(): int
    {
        return $this->current;
    }

    public function perPage(): int
    {
        return $this->perPage;
    }

    public function total(): int
    {
        return $this->total;
    }
}
