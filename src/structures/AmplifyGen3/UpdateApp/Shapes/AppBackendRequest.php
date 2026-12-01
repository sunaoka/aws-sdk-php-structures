<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $MigrationsDirectory
 */
class AppBackendRequest extends Shape
{
    /**
     * @param array{MigrationsDirectory?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
