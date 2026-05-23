<?php

namespace App\Enums;

enum BomProcessingStatus: string
{
    case Pending = 'pending';
    case Parsing = 'parsing';
    case Parsed = 'parsed';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';
}
