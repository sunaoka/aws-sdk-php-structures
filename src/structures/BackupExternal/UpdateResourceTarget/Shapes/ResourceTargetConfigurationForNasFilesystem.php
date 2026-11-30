<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceTarget\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $AllowUnencryptedDataTransfer
 */
class ResourceTargetConfigurationForNasFilesystem extends Shape
{
    /**
     * @param array{AllowUnencryptedDataTransfer: bool} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
