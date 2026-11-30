<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateExperiment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AgentCoreRuntimeDefinition|null $agentCoreRuntime
 * @property HttpsEndpointDefinition|null $httpsEndpoint
 * @property Unit|null $custom
 */
class TargetDefinition extends Shape
{
    /**
     * @param array{
     *     agentCoreRuntime?: AgentCoreRuntimeDefinition|null,
     *     httpsEndpoint?: HttpsEndpointDefinition|null,
     *     custom?: Unit|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
