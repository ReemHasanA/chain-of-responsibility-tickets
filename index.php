<?php

require_once __DIR__ .'/Handler.php';
require_once __DIR__ .'/Ticket.php';
require_once __DIR__ .'/Enums/CategoryEnum.php';
require_once __DIR__ .'/Enums/PriortyEnum.php';
require_once __DIR__ .'/Enums/StatusEnum.php';
require_once __DIR__ .'/Handlers/BasicSupportHandler.php';
require_once __DIR__ .'/Handlers/EngineeringHandler.php';
require_once __DIR__ .'/Handlers/ManagementHandler.php';
require_once __DIR__ .'/Handlers/TechnicalSupportHandler.php';

use Enums\CategoryEnum;
use Enums\PriortyEnum;
use Handlers\BasicSupportHandler;
use Handlers\EngineeringHandler;
use Handlers\ManagementHandler;
use Handlers\TechnicalSupportHandler;


$basic = new BasicSupportHandler();
$technical = new TechnicalSupportHandler();
$engineer = new EngineeringHandler();
$management = new ManagementHandler();

$ticket = new Ticket("T002","Abdalla", "App crashes on login", PriortyEnum::CRITICAL, CategoryEnum::BUG);

// main chain
$basic->setNext($technical)->setNext($engineer);

// skip engineering (replace it with management)
if ($ticket->priorty == PriortyEnum::CRITICAL) {
    $technical->setNext($management);
}

$basic->handle($ticket);

foreach ($ticket->output() as $log) {
    echo $log ."\n";
}
echo "Status:{$ticket->status->value}\n";