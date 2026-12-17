<?php

namespace Sunaoka\Aws\Structures\CloudWatchLogs\DescribeSubscriptionFilters\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $endpoint
 * @property string|null $logsEndpoint
 * @property string|null $tracesEndpoint
 * @property int<65536, 4194304>|null $maxPayloadSizeInBytes
 * @property array<string, string>|null $headers
 * @property HttpAuthentication $authentication
 */
class OtlpDestinationConfiguration extends Shape
{
    /**
     * @param array{
     *     endpoint?: string|null,
     *     logsEndpoint?: string|null,
     *     tracesEndpoint?: string|null,
     *     maxPayloadSizeInBytes?: int<65536, 4194304>|null,
     *     headers?: array<string, string>|null,
     *     authentication: HttpAuthentication
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
