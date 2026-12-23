<?php

namespace Sunaoka\Aws\Structures\Account\GetPrimaryEmailUpdateStatus;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'PENDING'|'ACCEPTED'|'COMPLETED'|'FAILED'|'PENDING_APPROVAL' $Status
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property Shapes\PrimaryEmailMpaStatus|null $MpaStatus
 */
class GetPrimaryEmailUpdateStatusResponse extends Response
{
}
