<?php

namespace Sunaoka\Aws\Structures\Iam\TagWorkloadIdentityTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityTemplateArn
 * @property list<Shapes\Tag> $Tags
 */
class TagWorkloadIdentityTemplateRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityTemplateArn: string,
     *     Tags: list<Shapes\Tag>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
