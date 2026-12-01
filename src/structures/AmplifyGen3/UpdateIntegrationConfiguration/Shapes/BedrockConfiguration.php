<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateIntegrationConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RegionName
 * @property string|null $ModelId
 */
class BedrockConfiguration extends Shape
{
    /**
     * @param array{
     *     RegionName: string,
     *     ModelId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
