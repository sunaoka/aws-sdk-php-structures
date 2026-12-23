<?php

namespace Sunaoka\Aws\Structures\Account\GetMpaConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CurrentTeamSessionArn
 * @property string|null $NewTeamSessionArn
 * @property 'PutMpaConfiguration'|'DeleteMpaConfiguration'|null $Operation
 * @property 'PENDING'|'APPROVED'|'FAILED'|'CANCELLED'|null $Status
 * @property string|null $RequestedTeamArn
 * @property 'V1'|null $RequestedProtectedActionsVersion
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 * @property \Aws\Api\DateTimeResult|null $CompletedAt
 */
class ConfigurationRequestDetails extends Shape
{
    /**
     * @param array{
     *     CurrentTeamSessionArn?: string|null,
     *     NewTeamSessionArn?: string|null,
     *     Operation?: 'PutMpaConfiguration'|'DeleteMpaConfiguration'|null,
     *     Status?: 'PENDING'|'APPROVED'|'FAILED'|'CANCELLED'|null,
     *     RequestedTeamArn?: string|null,
     *     RequestedProtectedActionsVersion?: 'V1'|null,
     *     StartedAt?: \Aws\Api\DateTimeResult|null,
     *     CompletedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
