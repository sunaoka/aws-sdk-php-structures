<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListBranches;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string|null $NextToken
 * @property int<1, 50>|null $MaxResults
 */
class ListBranchesRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     NextToken?: string|null,
     *     MaxResults?: int<1, 50>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
