<?php

namespace Sunaoka\Aws\Structures\S3Tables\PutStorageLensConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CSV'|'Parquet' $format
 * @property 'V_1' $outputSchemaVersion
 * @property string $accountId
 * @property string $arn
 * @property string|null $prefix
 * @property EncryptionConfiguration|null $encryption
 */
class S3BucketDestination extends Shape
{
    /**
     * @param array{
     *     format: 'CSV'|'Parquet',
     *     outputSchemaVersion: 'V_1',
     *     accountId: string,
     *     arn: string,
     *     prefix?: string|null,
     *     encryption?: EncryptionConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
