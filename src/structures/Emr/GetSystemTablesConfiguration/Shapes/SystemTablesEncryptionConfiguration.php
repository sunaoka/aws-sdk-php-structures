<?php

namespace Sunaoka\Aws\Structures\Emr\GetSystemTablesConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $KmsKeyArn
 */
class SystemTablesEncryptionConfiguration extends Shape
{
    /**
     * @param array{KmsKeyArn?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
