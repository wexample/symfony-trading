<?php

namespace Wexample\SymfonyTrading\Entity\Traits\Manipulator;

use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;
use Wexample\SymfonyTrading\Entity\ChartZone;

trait ChartZoneManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return ChartZone::class;
    }
}
