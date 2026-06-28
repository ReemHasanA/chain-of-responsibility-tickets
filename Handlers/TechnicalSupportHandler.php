<?php

namespace Handlers;

use Enums\CategoryEnum;
use Enums\PriortyEnum;
use Handler;

class TechnicalSupportHandler extends Handler
{
    protected string $levelName = "TechnicalSupport";
    public function canHandle($ticket)
    {
        return ($ticket->priorty == PriortyEnum::LOW 
        || $ticket->priorty == PriortyEnum::MEDIUM )
        && ($ticket->category == CategoryEnum::BUG
        || $ticket->category == CategoryEnum::TECHNICAL);
    }
}
