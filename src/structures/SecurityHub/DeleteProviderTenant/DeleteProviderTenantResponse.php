<?php

namespace Sunaoka\Aws\Structures\SecurityHub\DeleteProviderTenant;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $TenantId
 * @property string $TenantArn
 * @property 'PROVIDER_PROVISIONING_IN_PROGRESS'|'PROVIDER_PROVISIONING_COMPLETED'|'PROVIDER_PROVISIONING_FAILED'|'DELETED' $TenantStatus
 * @property string|null $TenantStatusReason
 */
class DeleteProviderTenantResponse extends Response
{
}
