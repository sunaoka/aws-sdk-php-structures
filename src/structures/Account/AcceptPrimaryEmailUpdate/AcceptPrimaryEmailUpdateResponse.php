<?php

namespace Sunaoka\Aws\Structures\Account\AcceptPrimaryEmailUpdate;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'PENDING'|'ACCEPTED'|'COMPLETED'|'FAILED'|'PENDING_APPROVAL'|null $Status
 * @property string|null $MpaSessionArn
 */
class AcceptPrimaryEmailUpdateResponse extends Response
{
}
