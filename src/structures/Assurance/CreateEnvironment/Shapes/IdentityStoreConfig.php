<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $instanceArn
 * @property string $identityCenterRole
 */
class IdentityStoreConfig extends Shape
{
    /**
     * @param array{
     *     instanceArn: string,
     *     identityCenterRole: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
