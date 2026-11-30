<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\CreateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $none
 * @property RuntimeCredentials|null $runtimeCredentials
 * @property ExtensionKey|null $extensionKey
 */
class Authentication extends Shape
{
    /**
     * @param array{
     *     none?: bool|null,
     *     runtimeCredentials?: RuntimeCredentials|null,
     *     extensionKey?: ExtensionKey|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
