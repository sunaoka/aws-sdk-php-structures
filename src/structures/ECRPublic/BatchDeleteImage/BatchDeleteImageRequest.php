<?php

namespace Sunaoka\Aws\Structures\ECRPublic\BatchDeleteImage;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property string $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property list<Shapes\ImageIdentifier> $imageIds
 */
class BatchDeleteImageRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryName: string,
     *     repositoryType?: 'FREE'|'PREMIUM'|null,
     *     imageIds: list<Shapes\ImageIdentifier>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
