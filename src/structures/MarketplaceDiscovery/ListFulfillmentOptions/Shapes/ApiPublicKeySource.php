<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\ListFulfillmentOptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ApiJwksKeySource|null $jwksKeySource
 * @property ApiKmsKeySource|null $kmsKeySource
 */
class ApiPublicKeySource extends Shape
{
    /**
     * @param array{
     *     jwksKeySource?: ApiJwksKeySource|null,
     *     kmsKeySource?: ApiKmsKeySource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
