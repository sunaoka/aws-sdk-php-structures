<?php

namespace Sunaoka\Aws\Structures\SecurityHub\GetProviderTenant;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TenantId
 */
class GetProviderTenantRequest extends Request
{
    /**
     * @param array{TenantId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
