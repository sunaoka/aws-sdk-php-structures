<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetStorageLensConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property StorageLensConfigurationItem|null $cloudWatchMetrics
 * @property S3BucketDestination|null $s3BucketDestination
 * @property StorageLensTableDestination|null $storageLensTableDestination
 */
class StorageLensDataExport extends Shape
{
    /**
     * @param array{
     *     cloudWatchMetrics?: StorageLensConfigurationItem|null,
     *     s3BucketDestination?: S3BucketDestination|null,
     *     storageLensTableDestination?: StorageLensTableDestination|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
