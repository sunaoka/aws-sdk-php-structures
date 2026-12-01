<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListNetworkConnectors\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $NetworkConnectorName
 * @property string $NetworkConnectorArn
 * @property 'CREATING'|'ACTIVE'|'CREATE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DELETING'|'DELETE_FAILED' $Status
 * @property string|null $StatusReason
 */
class NetworkConnectorSummary extends Shape
{
    /**
     * @param array{
     *     NetworkConnectorName: string,
     *     NetworkConnectorArn: string,
     *     Status: 'CREATING'|'ACTIVE'|'CREATE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DELETING'|'DELETE_FAILED',
     *     StatusReason?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
