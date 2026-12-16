<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'A2A'|'MCP' $integrationProtocolType
 * @property string $usageInstructions
 */
class ApiIntegrationProtocol extends Shape
{
    /**
     * @param array{
     *     integrationProtocolType: 'A2A'|'MCP',
     *     usageInstructions: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
