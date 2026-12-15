<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateTargetDomain;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $targetDomainId
 * @property 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC' $verificationMethod
 */
class UpdateTargetDomainRequest extends Request
{
    /**
     * @param array{
     *     targetDomainId: string,
     *     verificationMethod: 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
