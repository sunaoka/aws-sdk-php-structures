<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IdentityStoreConfig|null $config
 * @property bool|null $disabled
 */
class IdentityStoreUpdate extends Shape
{
    /**
     * @param array{
     *     config?: IdentityStoreConfig|null,
     *     disabled?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
