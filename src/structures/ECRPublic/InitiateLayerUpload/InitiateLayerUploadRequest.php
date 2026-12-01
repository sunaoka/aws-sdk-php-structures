<?php

namespace Sunaoka\Aws\Structures\ECRPublic\InitiateLayerUpload;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 */
class InitiateLayerUploadRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     repositoryType?: 'FREE'|'PREMIUM'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
