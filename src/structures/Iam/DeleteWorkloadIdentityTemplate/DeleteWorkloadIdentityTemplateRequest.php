<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 */
class DeleteWorkloadIdentityTemplateRequest extends Request
{
    /**
     * @param array{WorkloadIdentityTemplateArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
