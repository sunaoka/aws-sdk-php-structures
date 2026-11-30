<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProviderPool\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IdentityCenterConfiguration|null $associate
 * @property Unit|null $disassociate
 */
class IdentityCenterUpdate extends Shape
{
    /**
     * @param array{
     *     associate?: IdentityCenterConfiguration|null,
     *     disassociate?: Unit|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
