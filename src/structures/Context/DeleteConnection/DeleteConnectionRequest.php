<?php

namespace Sunaoka\Aws\Structures\Context\DeleteConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $connectionId
 * @property 'RETAIN'|'DELETE'|null $deletionMode
 */
class DeleteConnectionRequest extends Request
{
    /**
     * @param array{
     *     connectionId: string,
     *     deletionMode?: 'RETAIN'|'DELETE'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
