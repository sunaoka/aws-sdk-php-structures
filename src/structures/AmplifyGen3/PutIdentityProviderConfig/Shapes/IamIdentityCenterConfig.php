<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutIdentityProviderConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $InstanceArn
 * @property string|null $GroupId
 */
class IamIdentityCenterConfig extends Shape
{
    /**
     * @param array{
     *     InstanceArn?: string|null,
     *     GroupId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
