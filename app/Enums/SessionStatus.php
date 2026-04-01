<?php

namespace App\Enums;

enum SessionStatus: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Closed = 'closed';
}
