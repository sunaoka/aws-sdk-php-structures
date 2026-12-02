<?php

namespace Sunaoka\Aws\Structures\Assurance\GetEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $applicationArn
 * @property string|null $instanceArn
 * @property string|null $region
 * @property string|null $identityCenterRole
 */
class IdentityStoreInfo extends Shape
{
    /**
     * @param array{
     *     applicationArn?: string|null,
     *     instanceArn?: string|null,
     *     region?: string|null,
     *     identityCenterRole?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
