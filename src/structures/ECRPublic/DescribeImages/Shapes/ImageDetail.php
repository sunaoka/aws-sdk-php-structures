<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeImages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property string|null $imageDigest
 * @property list<string>|null $imageTags
 * @property int|null $imageSizeInBytes
 * @property \Aws\Api\DateTimeResult|null $imagePushedAt
 * @property string|null $imageManifestMediaType
 * @property string|null $artifactMediaType
 * @property string|null $subjectManifestDigest
 * @property 'ACTIVE'|'DEPRECATED'|null $imageStatus
 * @property \Aws\Api\DateTimeResult|null $scheduledDeletionAt
 */
class ImageDetail extends Shape
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName?: string|null,
     *     repositoryType?: 'FREE'|'PREMIUM'|null,
     *     imageDigest?: string|null,
     *     imageTags?: list<string>|null,
     *     imageSizeInBytes?: int|null,
     *     imagePushedAt?: \Aws\Api\DateTimeResult|null,
     *     imageManifestMediaType?: string|null,
     *     artifactMediaType?: string|null,
     *     subjectManifestDigest?: string|null,
     *     imageStatus?: 'ACTIVE'|'DEPRECATED'|null,
     *     scheduledDeletionAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
