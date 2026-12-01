<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DescribePremiumRepositories;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $registryId
 * @property list<string>|null $repositoryNames
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class DescribePremiumRepositoriesRequest extends Request
{
    /**
     * @param array{
     *     registryId?: string|null,
     *     repositoryNames?: list<string>|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
