<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetLookup;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $name
 * @property string $arn
 * @property string|null $description
 * @property list<string> $columns
 * @property int $rowCount
 * @property int $sizeBytes
 * @property string|null $kmsKeyArn
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class GetLookupResponse extends Response
{
}
