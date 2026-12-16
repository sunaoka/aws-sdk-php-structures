<?php

namespace Sunaoka\Aws\Structures\CODA\GetAccessGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AccessGroupArn
 */
class GetAccessGroupRequest extends Request
{
    /**
     * @param array{AccessGroupArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
