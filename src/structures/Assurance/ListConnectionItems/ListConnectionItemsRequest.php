<?php

namespace Sunaoka\Aws\Structures\Assurance\ListConnectionItems;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string|null $connectionId
 * @property Shapes\ConnectionProviderKey|null $providerConfig
 * @property string|null $parentId
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListConnectionItemsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     connectionId?: string|null,
     *     providerConfig?: Shapes\ConnectionProviderKey|null,
     *     parentId?: string|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
