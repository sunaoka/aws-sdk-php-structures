<?php

namespace Sunaoka\Aws\Structures\CloudWatchLogs\DescribeSubscriptionFilters\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ApiKeyAuthentication|null $apiKey
 * @property BearerTokenAuthentication|null $bearerToken
 * @property HttpBasicAuthentication|null $httpBasic
 */
class HttpAuthentication extends Shape
{
    /**
     * @param array{
     *     apiKey?: ApiKeyAuthentication|null,
     *     bearerToken?: BearerTokenAuthentication|null,
     *     httpBasic?: HttpBasicAuthentication|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
