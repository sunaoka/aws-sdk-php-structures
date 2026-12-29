<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\SetUsageLimit;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'POOL'|'GROUP'|'USER' $scope
 * @property string $scopeId
 * @property 'CREDIT' $resourceType
 * @property double|null $usageLimit
 * @property \Aws\Api\DateTimeResult $effectiveFrom
 */
class SetUsageLimitResponse extends Response
{
}
