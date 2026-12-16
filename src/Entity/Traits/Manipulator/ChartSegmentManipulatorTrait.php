<?php

namespace Wexample\SymfonyTrading\Entity\Traits\Manipulator;

use Wexample\SymfonyHelpers\Entity\Traits\Manipulator\EntityManipulatorTrait;
use Wexample\SymfonyTrading\Entity\ChartSegment;

trait ChartSegmentManipulatorTrait
{
    use EntityManipulatorTrait;

    public static function getEntityClassName(): string
    {
        return ChartSegment::class;
    }
}
