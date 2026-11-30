<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\GetCredentialProviderPool\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $idcInstanceArn
 */
class IdentityCenterConfiguration extends Shape
{
    /**
     * @param array{idcInstanceArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
