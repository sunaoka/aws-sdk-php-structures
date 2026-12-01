<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\ListIntentTypes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'DEFAULT'|null $IntentDomain
 * @property int<10, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListIntentTypesRequest extends Request
{
    /**
     * @param array{
     *     IntentDomain?: 'DEFAULT'|null,
     *     MaxResults?: int<10, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
