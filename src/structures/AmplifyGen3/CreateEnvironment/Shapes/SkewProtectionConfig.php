<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $Status
 * @property int<0, 604800>|null $CookieMaxAgeSeconds
 */
class SkewProtectionConfig extends Shape
{
    /**
     * @param array{
     *     Status?: 'ENABLED'|'DISABLED'|null,
     *     CookieMaxAgeSeconds?: int<0, 604800>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
