<?php

namespace Sunaoka\Aws\Structures\Backup\PutBackupVaultNotifications\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $BucketName
 * @property string|null $KeyPrefix
 * @property string $ExpectedBucketOwner
 * @property list<string> $ResourceTypes
 */
class ReportsInS3Configuration extends Shape
{
    /**
     * @param array{
     *     BucketName: string,
     *     KeyPrefix?: string|null,
     *     ExpectedBucketOwner: string,
     *     ResourceTypes: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
