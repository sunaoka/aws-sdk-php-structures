<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAliasRouting\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALL_AT_ONCE'|'CANARY_10_PERCENT_5_MINUTES'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES' $Preset
 */
class PresetConfig extends Shape
{
    /**
     * @param array{Preset: 'ALL_AT_ONCE'|'CANARY_10_PERCENT_5_MINUTES'|'CANARY_10_PERCENT_15_MINUTES'|'CANARY_10_PERCENT_30_MINUTES'|'LINEAR_10_PERCENT_EVERY_1_MINUTE'|'LINEAR_10_PERCENT_EVERY_3_MINUTES'|'LINEAR_10_PERCENT_EVERY_10_MINUTES'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
