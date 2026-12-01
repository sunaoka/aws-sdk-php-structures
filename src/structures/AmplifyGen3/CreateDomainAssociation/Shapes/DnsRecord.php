<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateDomainAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CNAME'|'TXT'|'A'|'AAAA'|'NS' $Type
 * @property string $Name
 * @property string $Value
 * @property 'CERTIFICATE_VALIDATION'|'OWNERSHIP_VERIFICATION'|'NAMESERVER_DELEGATION'|'DNS_VALIDATION' $Purpose
 */
class DnsRecord extends Shape
{
    /**
     * @param array{
     *     Type: 'CNAME'|'TXT'|'A'|'AAAA'|'NS',
     *     Name: string,
     *     Value: string,
     *     Purpose: 'CERTIFICATE_VALIDATION'|'OWNERSHIP_VERIFICATION'|'NAMESERVER_DELEGATION'|'DNS_VALIDATION'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
