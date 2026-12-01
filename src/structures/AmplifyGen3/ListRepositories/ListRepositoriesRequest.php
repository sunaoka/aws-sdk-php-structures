<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListRepositories;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'GITHUB'|'GITLAB' $Provider
 * @property string $Owner
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListRepositoriesRequest extends Request
{
    /**
     * @param array{
     *     Provider: 'GITHUB'|'GITLAB',
     *     Owner: string,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
