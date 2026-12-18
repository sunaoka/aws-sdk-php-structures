<?php

namespace Sunaoka\Aws\Structures\CloudFront\ListDistributionTenantsByCustomization\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Domain
 * @property 'active'|'inactive'|null $Status
 * @property 'domain-control-not-established'|'http-only-no-covering-certificate'|'http-only-expired-tenant-certificate'|'http-only-expired-distribution-certificate'|'https-distribution-certificate'|'https-tenant-certificate'|'not-evaluated'|null $StatusReasonCode
 * @property string|null $StatusReason
 * @property 'any'|'anycast-ip-list-only'|null $ServeOn
 */
class DomainResult extends Shape
{
    /**
     * @param array{
     *     Domain: string,
     *     Status?: 'active'|'inactive'|null,
     *     StatusReasonCode?: 'domain-control-not-established'|'http-only-no-covering-certificate'|'http-only-expired-tenant-certificate'|'http-only-expired-distribution-certificate'|'https-distribution-certificate'|'https-tenant-certificate'|'not-evaluated'|null,
     *     StatusReason?: string|null,
     *     ServeOn?: 'any'|'anycast-ip-list-only'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
