<?php

namespace Enums;

enum StatusEnum : string
{
    case PENDING = 'Pending';
    case IN_PROGRESS = 'In Progress';
    case RESOLVED = 'Resolved';
    case ESCALATED = 'Escalated';
}