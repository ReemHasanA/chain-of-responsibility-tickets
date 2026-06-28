<?php

namespace Handlers;

use Enums\CategoryEnum;
use Enums\PriortyEnum;
use Handler;

class BasicSupportHandler extends Handler
{
    protected string $levelName = "BasicSupport";
    public function canHandle($ticket)
    {
        if ($ticket->priorty != PriortyEnum::LOW)
            return false;
        if($ticket->category != CategoryEnum::ACCOUNT) 
            return false;

        return true;
    }
}
