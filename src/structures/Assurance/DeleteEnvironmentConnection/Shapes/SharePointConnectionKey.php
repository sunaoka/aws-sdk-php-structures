<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEnvironmentConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $tenantId
 */
class SharePointConnectionKey extends Shape
{
    /**
     * @param array{tenantId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
