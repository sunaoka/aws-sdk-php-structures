<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEnvironmentConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string|null $connectionId
 * @property Shapes\ConnectionProviderKey|null $providerConfig
 */
class DeleteEnvironmentConnectionRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     connectionId?: string|null,
     *     providerConfig?: Shapes\ConnectionProviderKey|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
