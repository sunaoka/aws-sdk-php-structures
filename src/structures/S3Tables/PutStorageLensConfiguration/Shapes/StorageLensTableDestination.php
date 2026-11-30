<?php

namespace Sunaoka\Aws\Structures\S3Tables\PutStorageLensConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $isEnabled
 * @property EncryptionConfiguration|null $encryption
 */
class StorageLensTableDestination extends Shape
{
    /**
     * @param array{
     *     isEnabled: bool,
     *     encryption?: EncryptionConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
