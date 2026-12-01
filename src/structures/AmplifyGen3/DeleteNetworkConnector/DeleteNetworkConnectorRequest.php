<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteNetworkConnector;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkConnectorName
 */
class DeleteNetworkConnectorRequest extends Request
{
    /**
     * @param array{NetworkConnectorName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
