<?php

namespace Sunaoka\Aws\Structures\ECRPublic\CompleteLayerUpload;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property string $uploadId
 * @property list<string> $layerDigests
 */
class CompleteLayerUploadRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     repositoryType?: 'FREE'|'PREMIUM'|null,
     *     uploadId: string,
     *     layerDigests: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
