<?php

namespace Sunaoka\Aws\Structures\ConnectCases\DeleteLayout;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $domainId
 * @property string $layoutId
 * @property 'ID'|'NAME'|null $identifierType
 */
class DeleteLayoutRequest extends Request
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
