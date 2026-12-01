<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteIntegrationConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ConnectionId
 */
class DeleteIntegrationConnectionRequest extends Request
{
    /**
     * @param array{ConnectionId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
