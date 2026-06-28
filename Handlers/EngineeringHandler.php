<?php

namespace Handlers;

use Enums\CategoryEnum;
use Enums\PriortyEnum;
use Handler;

class EngineeringHandler extends Handler
{
    protected string $levelName = "Engineering";
    public function canHandle($ticket)
    {
        return ($ticket->priorty == PriortyEnum::HIGH 
        && ($ticket->category == CategoryEnum::BUG
        || $ticket->category == CategoryEnum::TECHNICAL)) ;
    }
}
