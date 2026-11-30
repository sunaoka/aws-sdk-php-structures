<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $accessKeyId
 * @property SecretKey|null $secretKey
 */
class ExtensionKey extends Shape
{
    /**
     * @param array{
     *     accessKeyId?: string|null,
     *     secretKey?: SecretKey|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
