<?php

declare(strict_types=1);

namespace Modules\User\Enums;

enum DatabaseSessionRevocation
{
    case None;
    case All;
    case ExceptCurrent;
}
