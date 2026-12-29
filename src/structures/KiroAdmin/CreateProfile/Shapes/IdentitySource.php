<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\CreateProfile\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SSOIdentitySource|null $ssoIdentitySource
 * @property ExternalIdentitySource|null $externalIdentitySource
 */
class IdentitySource extends Shape
{
    /**
     * @param array{
     *     ssoIdentitySource?: SSOIdentitySource|null,
     *     externalIdentitySource?: ExternalIdentitySource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
