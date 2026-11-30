<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\CreateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Authentication|null $authentication
 * @property string|null $basePath
 */
class HttpInterfaceOptions extends Shape
{
    /**
     * @param array{
     *     authentication?: Authentication|null,
     *     basePath?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
