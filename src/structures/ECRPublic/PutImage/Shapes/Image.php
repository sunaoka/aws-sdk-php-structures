<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutImage\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property ImageIdentifier|null $imageId
 * @property string|null $imageManifest
 * @property string|null $imageManifestMediaType
 * @property string|null $subjectManifestDigest
 */
class Image extends Shape
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName?: string|null,
     *     repositoryType?: 'FREE'|'PREMIUM'|null,
     *     imageId?: ImageIdentifier|null,
     *     imageManifest?: string|null,
     *     imageManifestMediaType?: string|null,
     *     subjectManifestDigest?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
