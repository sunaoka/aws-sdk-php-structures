<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateExperiment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $name
 * @property string $serviceName
 * @property string $environment
 * @property TargetDefinition $definition
 */
class ExperimentTarget extends Shape
{
    /**
     * @param array{
     *     name?: string|null,
     *     serviceName: string,
     *     environment: string,
     *     definition: TargetDefinition
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
