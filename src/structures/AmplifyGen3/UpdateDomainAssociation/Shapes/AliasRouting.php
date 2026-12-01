<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateDomainAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AliasArn
 */
class AliasRouting extends Shape
{
    /**
     * @param array{AliasArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
