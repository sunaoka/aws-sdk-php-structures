<?php

namespace Sunaoka\Aws\Structures\S3Tables\ListStorageLensConfigurations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $homeRegion
 * @property string $id
 * @property string $storageLensArn
 * @property bool|null $isEnabled
 */
class StorageLensConfigurationSummary extends Shape
{
    /**
     * @param array{
     *     homeRegion: string,
     *     id: string,
     *     storageLensArn: string,
     *     isEnabled?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
