<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateAccessGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $AccessGroupArn
 * @property string|null $Name
 * @property string|null $Description
 */
class UpdateAccessGroupRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     AccessGroupArn: string,
     *     Name?: string|null,
     *     Description?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
