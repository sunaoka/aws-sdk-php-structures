<?php

namespace Sunaoka\Aws\Structures\CODA\GetAccessGroupPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AccessGroupArn
 */
class GetAccessGroupPolicyRequest extends Request
{
    /**
     * @param array{AccessGroupArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
