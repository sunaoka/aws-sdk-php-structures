<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAccountModels\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ModelId
 * @property string|null $Name
 * @property 'ASSOCIATED' $Status
 */
class AccountModel extends Shape
{
    /**
     * @param array{
     *     ModelId: string,
     *     Name?: string|null,
     *     Status: 'ASSOCIATED'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
