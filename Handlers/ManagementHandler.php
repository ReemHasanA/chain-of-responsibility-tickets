<?php

namespace Handlers;

use Enums\CategoryEnum;
use Enums\PriortyEnum;
use Handler;

class ManagementHandler extends Handler
{
    protected string $levelName = "Management";
    public function canHandle($ticket)
    {
        return $ticket->priorty == PriortyEnum::CRITICAL;
    }
}
