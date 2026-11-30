<?php

namespace Sunaoka\Aws\Structures\S3\GetPart;

use Sunaoka\Aws\Structures\Response;

/**
 * @property \Psr\Http\Message\StreamInterface $Body
 * @property string|null $AcceptRanges
 * @property int|null $ContentLength
 * @property string|null $ETag
 * @property 'IN_PROGRESS'|'COMPLETED'|null $MultipartUploadStatus
 * @property string|null $ChecksumCRC32
 * @property string|null $ChecksumCRC32C
 * @property string|null $ChecksumCRC64NVME
 * @property string|null $ChecksumSHA1
 * @property string|null $ChecksumSHA256
 * @property string|null $ChecksumSHA512
 * @property string|null $ChecksumMD5
 * @property string|null $ChecksumXXHASH64
 * @property string|null $ChecksumXXHASH3
 * @property string|null $ChecksumXXHASH128
 * @property string|null $VersionId
 * @property string|null $ContentRange
 * @property 'AES256'|'aws:fsx'|'aws:backup'|'aws:kms'|'aws:kms:dsse'|null $ServerSideEncryption
 * @property string|null $SSEKMSKeyId
 * @property bool|null $BucketKeyEnabled
 * @property 'STANDARD'|'REDUCED_REDUNDANCY'|'STANDARD_IA'|'ONEZONE_IA'|'INTELLIGENT_TIERING'|'GLACIER'|'DEEP_ARCHIVE'|'OUTPOSTS'|'GLACIER_IR'|'SNOW'|'EXPRESS_ONEZONE'|'FSX_OPENZFS'|'FSX_ONTAP'|'AWS_BACKUP_WARM'|'AWS_BACKUP_LOW_COST_WARM'|null $StorageClass
 * @property 'requester'|null $RequestCharged
 */
class GetPartResponse extends Response
{
}
