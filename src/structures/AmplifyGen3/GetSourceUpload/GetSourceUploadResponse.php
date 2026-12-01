<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetSourceUpload;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $SourceUploadId
 * @property Shapes\ZipUpload $ZipUpload
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UploadExpiresAt
 * @property int<0, max> $SizeInBytes
 */
class GetSourceUploadResponse extends Response
{
}
