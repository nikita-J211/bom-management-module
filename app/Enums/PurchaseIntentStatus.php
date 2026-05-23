<?php

namespace App\Enums;

enum PurchaseIntentStatus: string
{
    case Pending = 'pending';
    case Acknowledged = 'acknowledged';
    case PoRaised = 'po_raised';
}
