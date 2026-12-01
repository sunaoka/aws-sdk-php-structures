<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListDeploymentsForAppRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
