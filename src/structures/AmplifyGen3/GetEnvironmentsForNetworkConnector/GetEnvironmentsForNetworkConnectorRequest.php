<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetEnvironmentsForNetworkConnector;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkConnectorName
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class GetEnvironmentsForNetworkConnectorRequest extends Request
{
    /**
     * @param array{
     *     NetworkConnectorName: string,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
