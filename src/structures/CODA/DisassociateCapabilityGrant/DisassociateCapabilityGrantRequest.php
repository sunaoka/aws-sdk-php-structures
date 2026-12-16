<?php

namespace Sunaoka\Aws\Structures\CODA\DisassociateCapabilityGrant;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $AccessGroupArn
 * @property string $CapabilityGrantArn
 */
class DisassociateCapabilityGrantRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     AccessGroupArn: string,
     *     CapabilityGrantArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
