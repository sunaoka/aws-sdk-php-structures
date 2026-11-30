<?php

namespace Sunaoka\Aws\Structures\S3\GetPart;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Bucket
 * @property string $Key
 * @property string|null $Range
 * @property 'requester'|null $RequestPayer
 * @property string $UploadId
 * @property int $PartNumber
 * @property string|null $ExpectedBucketOwner
 * @property 'ENABLED'|null $ChecksumMode
 */
class GetPartRequest extends Request
{
    /**
     * @param array{
     *     Bucket: string,
     *     Key: string,
     *     Range?: string|null,
     *     RequestPayer?: 'requester'|null,
     *     UploadId: string,
     *     PartNumber: int,
     *     ExpectedBucketOwner?: string|null,
     *     ChecksumMode?: 'ENABLED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
