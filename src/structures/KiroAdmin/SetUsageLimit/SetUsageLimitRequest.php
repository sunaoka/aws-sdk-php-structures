<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\SetUsageLimit;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'POOL'|'GROUP'|'USER' $scope
 * @property string $scopeId
 * @property 'CREDIT' $resourceType
 * @property double|null $usageLimit
 * @property string|null $clientToken
 */
class SetUsageLimitRequest extends Request
{
    /**
     * @param array{
     *     scope: 'POOL'|'GROUP'|'USER',
     *     scopeId: string,
     *     resourceType: 'CREDIT',
     *     usageLimit?: double|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
