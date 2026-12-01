<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListApiKeys;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $BranchArn
 * @property 'ACTIVE'|'INACTIVE'|null $Status
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListApiKeysRequest extends Request
{
    /**
     * @param array{
     *     BranchArn: string,
     *     Status?: 'ACTIVE'|'INACTIVE'|null,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
