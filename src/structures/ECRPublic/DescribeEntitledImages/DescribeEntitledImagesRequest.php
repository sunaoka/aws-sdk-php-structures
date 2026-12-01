<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledImages;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $repositoryName
 * @property string $registryAlias
 * @property list<Shapes\ImageIdentifier>|null $imageIds
 * @property string|null $nextToken
 * @property int<1, 1000>|null $maxResults
 */
class DescribeEntitledImagesRequest extends Request
{
    /**
     * @param array{
     *     repositoryName: string,
     *     registryAlias: string,
     *     imageIds?: list<Shapes\ImageIdentifier>|null,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 1000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
