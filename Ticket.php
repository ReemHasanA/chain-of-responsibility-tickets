<?php

use Enums\CategoryEnum;
use Enums\PriortyEnum;
use Enums\StatusEnum;

class Ticket
{
    public string $id;
    public string $customerName;
    public string $description;
    public PriortyEnum $priorty;
    public CategoryEnum $category;
    public StatusEnum $status;
    private array $logs;

    public function __construct($id, $customerName, $description, $priorty, $category)
    {
        $this->id = $id;
        $this->customerName = $customerName;
        $this->description = $description;
        $this->priorty = $priorty;
        $this->category = $category;
        $this->status = StatusEnum::PENDING;
        $this->logs = [];
    }
    public function addLog($msg)
    {
        $this->logs[] = $msg;
    }
    public function output()
    {
        return $this->logs;
    }
}
