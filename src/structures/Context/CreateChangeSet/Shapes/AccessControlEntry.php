<?php

namespace Sunaoka\Aws\Structures\Context\CreateChangeSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALLOW'|'DENY' $access
 * @property string $principalId
 * @property 'USER'|'GROUP'|null $principalType
 */
class AccessControlEntry extends Shape
{
    /**
     * @param array{
     *     access: 'ALLOW'|'DENY',
     *     principalId: string,
     *     principalType?: 'USER'|'GROUP'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
