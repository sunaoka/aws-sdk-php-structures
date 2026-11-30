<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetAlert\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property TelemetryRule|null $telemetryRule
 * @property SloRule|null $sloRule
 */
class Rule extends Shape
{
    /**
     * @param array{
     *     telemetryRule?: TelemetryRule|null,
     *     sloRule?: SloRule|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
