<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironmentConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property Shapes\ConnectionProviderConfig $providerConfig
 */
class CreateEnvironmentConnectionRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     providerConfig: Shapes\ConnectionProviderConfig
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
