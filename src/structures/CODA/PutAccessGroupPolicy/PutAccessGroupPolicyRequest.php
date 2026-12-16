<?php

namespace Sunaoka\Aws\Structures\CODA\PutAccessGroupPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $AccessGroupArn
 * @property string $PolicyDocument
 */
class PutAccessGroupPolicyRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     AccessGroupArn: string,
     *     PolicyDocument: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
