<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'OPEN_API'|'SMITHY_AST' $endpointSchemaType
 * @property string $schemaUrl
 */
class ApiEndpointSchema extends Shape
{
    /**
     * @param array{
     *     endpointSchemaType: 'OPEN_API'|'SMITHY_AST',
     *     schemaUrl: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
