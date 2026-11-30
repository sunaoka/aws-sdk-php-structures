<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $endpointArn
 * @property string|null $requestTemplate
 * @property string|null $version
 */
class AgentCoreRuntimeTarget extends Shape
{
    /**
     * @param array{
     *     endpointArn: string,
     *     requestTemplate?: string|null,
     *     version?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
