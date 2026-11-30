<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticConnectors\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'HOSTED'|'LOCAL' $ServerType
 * @property 'OAUTH'|'API_KEY'|'NONE' $AuthType
 * @property 'ACTIVATED'|'DEACTIVATED'|'PENDING'|'PENDING_DELETE'|'ACTIVATION_ERROR'|'DEACTIVATION_ERROR' $ActivationStatus
 */
class AgenticConnectorSummary extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     ServerType: 'HOSTED'|'LOCAL',
     *     AuthType: 'OAUTH'|'API_KEY'|'NONE',
     *     ActivationStatus: 'ACTIVATED'|'DEACTIVATED'|'PENDING'|'PENDING_DELETE'|'ACTIVATION_ERROR'|'DEACTIVATION_ERROR'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
