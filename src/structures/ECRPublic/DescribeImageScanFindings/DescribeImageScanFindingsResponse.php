<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeImageScanFindings;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property Shapes\ImageIdentifier|null $imageId
 * @property Shapes\ImageScanStatus $imageScanStatus
 * @property Shapes\ImageScanFindings|null $imageScanFindings
 * @property string|null $nextToken
 */
class DescribeImageScanFindingsResponse extends Response
{
}
