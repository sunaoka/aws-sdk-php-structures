<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityProviderDeletionStatus;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DeletionTaskId
 */
class GetWorkloadIdentityProviderDeletionStatusRequest extends Request
{
    /**
     * @param array{DeletionTaskId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
