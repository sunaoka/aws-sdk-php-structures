<?php

namespace Sunaoka\Aws\Structures\SecurityHub\ListProviderTenants\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $TenantId
 * @property string $TenantArn
 * @property string $ProductId
 * @property 'PROVIDER_PROVISIONING_IN_PROGRESS'|'PROVIDER_PROVISIONING_COMPLETED'|'PROVIDER_PROVISIONING_FAILED'|'DELETED' $TenantStatus
 * @property string|null $TenantStatusReason
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class ProviderTenantSummary extends Shape
{
    /**
     * @param array{
     *     TenantId: string,
     *     TenantArn: string,
     *     ProductId: string,
     *     TenantStatus: 'PROVIDER_PROVISIONING_IN_PROGRESS'|'PROVIDER_PROVISIONING_COMPLETED'|'PROVIDER_PROVISIONING_FAILED'|'DELETED',
     *     TenantStatusReason?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
