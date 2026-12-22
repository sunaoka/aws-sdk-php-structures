<?php

namespace Sunaoka\Aws\Structures\SecurityHub\DeleteProviderTenant;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TenantId
 * @property string|null $ClientToken
 */
class DeleteProviderTenantRequest extends Request
{
    /**
     * @param array{
     *     TenantId: string,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
