<?php

namespace Sunaoka\Aws\Structures\QConnect\CreateAIAgentVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CONTEXT_DATA' $destinationType
 * @property DestinationTypeConfiguration $destination
 */
class DestinationConfiguration extends Shape
{
    /**
     * @param array{
     *     destinationType: 'CONTEXT_DATA',
     *     destination: DestinationTypeConfiguration
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
