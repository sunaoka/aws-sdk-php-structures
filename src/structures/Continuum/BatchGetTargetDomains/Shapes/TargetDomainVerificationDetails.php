<?php

namespace Sunaoka\Aws\Structures\Continuum\BatchGetTargetDomains\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC'|null $method
 * @property TargetDomainDnsVerification|null $dnsTxt
 * @property TargetDomainHttpVerification|null $httpRoute
 */
class TargetDomainVerificationDetails extends Shape
{
    /**
     * @param array{
     *     method?: 'DNS_TXT'|'HTTP_ROUTE'|'PRIVATE_VPC'|null,
     *     dnsTxt?: TargetDomainDnsVerification|null,
     *     httpRoute?: TargetDomainHttpVerification|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
