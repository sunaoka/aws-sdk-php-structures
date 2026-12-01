<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDomainAssociationsForApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListDomainAssociationsForAppRequest extends Request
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
