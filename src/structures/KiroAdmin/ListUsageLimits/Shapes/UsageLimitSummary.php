<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListUsageLimits\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'POOL'|'GROUP'|'USER' $scope
 * @property string $scopeId
 * @property 'CREDIT' $resourceType
 * @property double|null $usageLimit
 * @property \Aws\Api\DateTimeResult $effectiveFrom
 */
class UsageLimitSummary extends Shape
{
    /**
     * @param array{
     *     scope: 'POOL'|'GROUP'|'USER',
     *     scopeId: string,
     *     resourceType: 'CREDIT',
     *     usageLimit?: double|null,
     *     effectiveFrom: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
