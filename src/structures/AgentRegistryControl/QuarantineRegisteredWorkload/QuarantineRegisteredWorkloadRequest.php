<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\QuarantineRegisteredWorkload;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $registryId
 * @property string $recordId
 * @property string $reason
 */
class QuarantineRegisteredWorkloadRequest extends Request
{
    /**
     * @param array{
     *     registryId: string,
     *     recordId: string,
     *     reason: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
