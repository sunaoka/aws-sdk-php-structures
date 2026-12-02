<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityProviderDeletionStatus;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property 'SUCCEEDED'|'IN_PROGRESS'|'FAILED'|'NOT_STARTED' $Status
 */
class GetWorkloadIdentityProviderDeletionStatusResponse extends Response
{
}
