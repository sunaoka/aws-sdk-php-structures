<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetStorageLensConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $isEnabled
 */
class StorageLensConfigurationItem extends Shape
{
    /**
     * @param array{isEnabled: bool} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
