<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateTrafficDistribution\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<ChannelsDistribution> $Distributions
 */
class ChannelsConfig extends Shape
{
    /**
     * @param array{Distributions: list<ChannelsDistribution>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
