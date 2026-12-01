<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribeEntitledImageTags;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $repositoryName
 * @property string $registryAlias
 * @property string|null $nextToken
 * @property int<1, 1000>|null $maxResults
 */
class DescribeEntitledImageTagsRequest extends Request
{
    /**
     * @param array{
     *     repositoryName: string,
     *     registryAlias: string,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 1000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
