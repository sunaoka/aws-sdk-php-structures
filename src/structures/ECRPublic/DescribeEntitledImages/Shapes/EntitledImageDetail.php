<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledImages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $repositoryName
 * @property string|null $imageDigest
 * @property list<string>|null $imageTags
 * @property int|null $imageSizeInBytes
 * @property \Aws\Api\DateTimeResult|null $imagePushedAt
 * @property string|null $imageManifestMediaType
 * @property string|null $artifactMediaType
 * @property 'ACTIVE'|'DEPRECATED'|null $imageStatus
 * @property \Aws\Api\DateTimeResult|null $scheduledDeletionAt
 */
class EntitledImageDetail extends Shape
{
    /**
     * @param array{
     *     repositoryName?: string|null,
     *     imageDigest?: string|null,
     *     imageTags?: list<string>|null,
     *     imageSizeInBytes?: int|null,
     *     imagePushedAt?: \Aws\Api\DateTimeResult|null,
     *     imageManifestMediaType?: string|null,
     *     artifactMediaType?: string|null,
     *     imageStatus?: 'ACTIVE'|'DEPRECATED'|null,
     *     scheduledDeletionAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
