<?php

namespace Sunaoka\Aws\Structures\Iam\UntagWorkloadIdentityTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 * @property list<string> $TagKeys
 */
class UntagWorkloadIdentityTemplateRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityTemplateArn: string,
     *     TagKeys: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
