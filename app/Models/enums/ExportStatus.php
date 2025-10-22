<?php

namespace App\Enums;

enum ExportStatus: string // El "string" indica que el valor será una cadena
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case READY = 'ready';
    case FAILED = 'failed';
}