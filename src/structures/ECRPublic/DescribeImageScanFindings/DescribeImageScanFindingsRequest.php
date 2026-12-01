<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeImageScanFindings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property Shapes\ImageIdentifier $imageId
 * @property string|null $nextToken
 * @property int<1, 100>|null $maxResults
 */
class DescribeImageScanFindingsRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     repositoryType?: 'FREE'|'PREMIUM'|null,
     *     imageId: Shapes\ImageIdentifier,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 100>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
