<?php

namespace Sunaoka\Aws\Structures\CODA\RejectDelegationRenewal;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $DelegationArn
 */
class RejectDelegationRenewalRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DelegationArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
