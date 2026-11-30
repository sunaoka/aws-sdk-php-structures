<?php

namespace Sunaoka\Aws\Structures\Glue\UpdateSystemTable\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EncryptionType
 * @property string|null $KmsKeyArn
 */
class SystemTableEncryptionConfiguration extends Shape
{
    /**
     * @param array{
     *     EncryptionType: string,
     *     KmsKeyArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
