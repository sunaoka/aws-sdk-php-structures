<?php

namespace Sunaoka\Aws\Structures\StorageGateway\DescribeSMBSettings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'LDAP'|'LDAPS'|null $Transport
 * @property list<SMBLdapsCertificateInfo>|null $Certificates
 */
class SMBLdapsSettings extends Shape
{
    /**
     * @param array{
     *     Transport?: 'LDAP'|'LDAPS'|null,
     *     Certificates?: list<SMBLdapsCertificateInfo>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
