<?php

namespace Sunaoka\Aws\Structures\ConnectCases\GetLayout;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string $layoutId
 * @property 'ID'|'NAME'|null $identifierType
 */
class GetLayoutRequest extends Request
{
    /**
     * @param array{
     *     domainId: string,
     *     layoutId: string,
     *     identifierType?: 'ID'|'NAME'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
