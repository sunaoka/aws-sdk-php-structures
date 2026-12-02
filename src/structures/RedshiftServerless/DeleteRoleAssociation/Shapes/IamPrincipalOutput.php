<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteRoleAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $arn
 * @property string|null $resolvedUniqueId
 */
class IamPrincipalOutput extends Shape
{
    /**
     * @param array{
     *     arn: string,
     *     resolvedUniqueId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
