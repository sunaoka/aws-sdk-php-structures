<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string|null $NextToken
 * @property int<1, 50>|null $MaxResults
 */
class ListEnvironmentsRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     NextToken?: string|null,
     *     MaxResults?: int<1, 50>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
