<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListGitBranches;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'GITHUB'|'GITLAB' $Provider
 * @property string $Owner
 * @property string|null $RepositoryName
 * @property string $RepositoryPath
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListGitBranchesRequest extends Request
{
    /**
     * @param array{
     *     Provider: 'GITHUB'|'GITLAB',
     *     Owner: string,
     *     RepositoryName?: string|null,
     *     RepositoryPath: string,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
