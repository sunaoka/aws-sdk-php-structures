<?php

namespace Sunaoka\Aws\Structures\CODA\CreateDelegationRenewal;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $DelegationArn
 * @property \Aws\Api\DateTimeResult $ProposedExpiresAt
 * @property string|null $Message
 */
class CreateDelegationRenewalRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     DelegationArn: string,
     *     ProposedExpiresAt: \Aws\Api\DateTimeResult,
     *     Message?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
