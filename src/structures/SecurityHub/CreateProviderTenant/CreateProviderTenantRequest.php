<?php

namespace Sunaoka\Aws\Structures\SecurityHub\CreateProviderTenant;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ProductId
 * @property list<Shapes\TenantDataItem>|null $TenantData
 * @property string|null $KmsEncryptionKeyId
 * @property 'CUSTOMER_MANAGED_KEY'|'AWS_OWNED_KEY'|null $EncryptionKeyType
 * @property string|null $ClientToken
 * @property array<string, string>|null $Tags
 */
class CreateProviderTenantRequest extends Request
{
    /**
     * @param array{
     *     ProductId: string,
     *     TenantData?: list<Shapes\TenantDataItem>|null,
     *     KmsEncryptionKeyId?: string|null,
     *     EncryptionKeyType?: 'CUSTOMER_MANAGED_KEY'|'AWS_OWNED_KEY'|null,
     *     ClientToken?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
