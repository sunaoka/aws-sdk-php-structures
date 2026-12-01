<?php

namespace Sunaoka\Aws\Structures\QConnect\CreateAIAgentVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DestinationConfiguration $destinationConfiguration
 * @property DataConfiguration $dataConfiguration
 */
class ContextConfigurationEntry extends Shape
{
    /**
     * @param array{
     *     destinationConfiguration: DestinationConfiguration,
     *     dataConfiguration: DataConfiguration
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
