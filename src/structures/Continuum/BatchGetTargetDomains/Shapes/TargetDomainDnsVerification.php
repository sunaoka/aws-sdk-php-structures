<?php

namespace Sunaoka\Aws\Structures\Continuum\BatchGetTargetDomains\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $token
 * @property string|null $dnsRecordName
 * @property 'TXT'|null $dnsRecordType
 */
class TargetDomainDnsVerification extends Shape
{
    /**
     * @param array{
     *     token?: string|null,
     *     dnsRecordName?: string|null,
     *     dnsRecordType?: 'TXT'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
