<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 */
class GetWorkloadIdentityTemplateRequest extends Request
{
    /**
     * @param array{WorkloadIdentityTemplateArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
