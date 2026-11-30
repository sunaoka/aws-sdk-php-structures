<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\UpdateAgenticConnectorActivationStatus;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AgenticConnectorId
 * @property 'ACTIVATED'|'DEACTIVATED' $ActivationStatus
 */
class UpdateAgenticConnectorActivationStatusRequest extends Request
{
    /**
     * @param array{
     *     AgenticConnectorId: string,
     *     ActivationStatus: 'ACTIVATED'|'DEACTIVATED'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
