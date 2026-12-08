<?php

namespace Sunaoka\Aws\Structures\GroundStation\GetMissionProfileConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Frequency $centerFrequency
 * @property 'RIGHT_HAND'|'LEFT_HAND'|'NONE'|null $polarization
 * @property FrequencyBandwidth|null $bandwidth
 */
class UplinkSpectrumConfig extends Shape
{
    /**
     * @param array{
     *     centerFrequency: Frequency,
     *     polarization?: 'RIGHT_HAND'|'LEFT_HAND'|'NONE'|null,
     *     bandwidth?: FrequencyBandwidth|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
