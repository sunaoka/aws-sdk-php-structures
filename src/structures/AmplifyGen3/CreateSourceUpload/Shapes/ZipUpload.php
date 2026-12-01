<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateSourceUpload\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Digest
 * @property string $UploadUrl
 * @property \Aws\Api\DateTimeResult $UrlExpiresAt
 */
class ZipUpload extends Shape
{
    /**
     * @param array{
     *     Digest: string,
     *     UploadUrl: string,
     *     UrlExpiresAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
