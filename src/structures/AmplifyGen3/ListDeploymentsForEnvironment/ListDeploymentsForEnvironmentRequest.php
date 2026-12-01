<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListDeploymentsForEnvironmentRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
