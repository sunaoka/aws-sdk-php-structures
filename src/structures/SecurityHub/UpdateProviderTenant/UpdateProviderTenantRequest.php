<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateProviderTenant;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TenantId
 * @property string|null $KmsEncryptionKeyId
 * @property 'CUSTOMER_MANAGED_KEY'|'AWS_OWNED_KEY'|null $EncryptionKeyType
 * @property string|null $ClientToken
 */
class UpdateProviderTenantRequest extends Request
{
    /**
     * @param array{
     *     TenantId: string,
     *     KmsEncryptionKeyId?: string|null,
     *     EncryptionKeyType?: 'CUSTOMER_MANAGED_KEY'|'AWS_OWNED_KEY'|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
