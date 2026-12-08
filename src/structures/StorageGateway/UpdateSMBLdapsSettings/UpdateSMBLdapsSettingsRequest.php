<?php

namespace Sunaoka\Aws\Structures\StorageGateway\UpdateSMBLdapsSettings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $GatewayARN
 * @property 'LDAP'|'LDAPS' $Transport
 * @property string|null $LdapsCaCertificateBundle
 */
class UpdateSMBLdapsSettingsRequest extends Request
{
    /**
     * @param array{
     *     GatewayARN: string,
     *     Transport: 'LDAP'|'LDAPS',
     *     LdapsCaCertificateBundle?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
