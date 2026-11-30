<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AgentCoreRuntimeTarget|null $agentCoreRuntime
 * @property HttpsEndpointTarget|null $httpsEndpoint
 * @property CustomTarget|null $custom
 */
class TargetConfig extends Shape
{
    /**
     * @param array{
     *     agentCoreRuntime?: AgentCoreRuntimeTarget|null,
     *     httpsEndpoint?: HttpsEndpointTarget|null,
     *     custom?: CustomTarget|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
