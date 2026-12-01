<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListSourceUploads\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $SourceUploadId
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UploadExpiresAt
 * @property int<0, max> $SizeInBytes
 */
class SourceUploadSummary extends Shape
{
    /**
     * @param array{
     *     SourceUploadId: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UploadExpiresAt: \Aws\Api\DateTimeResult,
     *     SizeInBytes: int<0, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
