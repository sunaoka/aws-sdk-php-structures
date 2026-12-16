<?php

namespace Sunaoka\Aws\Structures\CODA\DeleteAccessGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $AccessGroupArn
 */
class DeleteAccessGroupRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     AccessGroupArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
