<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationConnections;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $IntegrationArn
 * @property string|null $EnvironmentArn
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListIntegrationConnectionsRequest extends Request
{
    /**
     * @param array{
     *     IntegrationArn?: string|null,
     *     EnvironmentArn?: string|null,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
