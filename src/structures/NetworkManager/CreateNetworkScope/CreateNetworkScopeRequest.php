<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateNetworkScope;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Name
 * @property 'ACCOUNTS'|'ORGANIZATIONS' $AccessMode
 * @property list<string> $NetworkScopeRegions
 * @property list<Shapes\Tag>|null $Tags
 * @property string|null $ClientToken
 */
class CreateNetworkScopeRequest extends Request
{
    /**
     * @param array{
     *     Name: string,
     *     AccessMode: 'ACCOUNTS'|'ORGANIZATIONS',
     *     NetworkScopeRegions: list<string>,
     *     Tags?: list<Shapes\Tag>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
