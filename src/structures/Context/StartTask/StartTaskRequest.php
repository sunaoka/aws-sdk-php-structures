<?php

namespace Sunaoka\Aws\Structures\Context\StartTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property string|null $clientToken
 * @property string|null $description
 * @property Shapes\TaskInputConfiguration $inputConfiguration
 * @property Shapes\AccessControlConfig|null $accessControlConfig
 */
class StartTaskRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     clientToken?: string|null,
     *     description?: string|null,
     *     inputConfiguration: Shapes\TaskInputConfiguration,
     *     accessControlConfig?: Shapes\AccessControlConfig|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
