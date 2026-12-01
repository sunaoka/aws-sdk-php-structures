<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeMlflowApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $Status
 * @property string|null $AdminPrincipalArn
 */
class AccessControlConfiguration extends Shape
{
    /**
     * @param array{
     *     Status?: 'ENABLED'|'DISABLED'|null,
     *     AdminPrincipalArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
