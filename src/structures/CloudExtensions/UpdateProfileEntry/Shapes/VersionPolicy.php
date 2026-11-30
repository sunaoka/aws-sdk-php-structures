<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AUTOMATIC'|'MANUAL'|null $updateStrategy
 * @property string|null $versionSelector
 */
class VersionPolicy extends Shape
{
    /**
     * @param array{
     *     updateStrategy?: 'AUTOMATIC'|'MANUAL'|null,
     *     versionSelector?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
