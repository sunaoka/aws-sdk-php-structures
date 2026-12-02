<?php

namespace Sunaoka\Aws\Structures\Context\PutTrace\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<AccessControlEntry>|null $accessControlList
 */
class AccessControlConfig extends Shape
{
    /**
     * @param array{accessControlList?: list<AccessControlEntry>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
