<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $name
 * @property 'STATIC'|'DYNAMIC'|null $endpointType
 * @property string|null $endpointUrl
 * @property string|null $description
 * @property list<'API_KEY'|'OAUTH2'|'PAYMENT_TOKEN'>|null $authorizationTypes
 * @property list<ApiIntegrationProtocol>|null $integrationProtocols
 * @property list<ApiEndpointSchema>|null $schemas
 * @property list<ApiEndpointUrlParameter>|null $endpointUrlParameters
 * @property string|null $estimatedCostDescription
 */
class ApiEndpoint extends Shape
{
    /**
     * @param array{
     *     name?: string|null,
     *     endpointType?: 'STATIC'|'DYNAMIC'|null,
     *     endpointUrl?: string|null,
     *     description?: string|null,
     *     authorizationTypes?: list<'API_KEY'|'OAUTH2'|'PAYMENT_TOKEN'>|null,
     *     integrationProtocols?: list<ApiIntegrationProtocol>|null,
     *     schemas?: list<ApiEndpointSchema>|null,
     *     endpointUrlParameters?: list<ApiEndpointUrlParameter>|null,
     *     estimatedCostDescription?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
