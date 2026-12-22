<?php

namespace Sunaoka\Aws\Structures\SecurityHub\CreateProviderTenant;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $TenantId
 * @property string $TenantArn
 * @property string $ProductId
 * @property list<Shapes\TenantDataItem> $TenantData
 * @property 'CUSTOMER_MANAGED_KEY'|'AWS_OWNED_KEY' $EncryptionKeyType
 * @property string|null $KmsEncryptionKeyArn
 * @property 'PROVIDER_PROVISIONING_IN_PROGRESS'|'PROVIDER_PROVISIONING_COMPLETED'|'PROVIDER_PROVISIONING_FAILED'|'DELETED' $TenantStatus
 * @property string|null $TenantStatusReason
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class CreateProviderTenantResponse extends Response
{
}
