<?php

namespace Sunaoka\Aws\Structures\Assurance\ListDiscoveredResources\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $resourceIdentifier
 * @property string $resourceType
 * @property string|null $accountId
 * @property string|null $region
 */
class DiscoveredResource extends Shape
{
    /**
     * @param array{
     *     resourceIdentifier: string,
     *     resourceType: string,
     *     accountId?: string|null,
     *     region?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
