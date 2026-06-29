<?php

use Enums\StatusEnum;

abstract class Handler
{
    private $next;
    protected string $levelName;
    abstract function canHandle($ticket);
    public function setNext(Handler $handler)
    {
        if ($this != $handler) {
            $this->next = $handler;
        }

        return $handler;
    }
    public function resolve($ticket)
    {
        $ticket->status = StatusEnum::RESOLVED;
        $ticket->addLog("[{$this->levelName}] Handling ticket {$ticket->id}: {$ticket->description}");

        return ;
    }
    public function handle($ticket)
    {
        if($this->canHandle($ticket)){
            return $this->resolve($ticket);
        }
        
        $ticket->addLog("[{$this->levelName}] Cannot handle {$ticket->id}, passing to next...");

        if($this->next)
        {
            return $this->next->handle($ticket);
        }

        $ticket->status = StatusEnum::ESCALATED;
        $ticket->addLog("Ticket {$ticket->id} reached end of chain unhandled");
    }
}