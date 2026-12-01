<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AccessLogConfig|null $AccessLogConfig
 * @property EnvironmentAliasConfig|null $EnvironmentAliasConfig
 * @property SkewProtectionConfig|null $SkewProtectionConfig
 */
class EnvironmentWebConfig extends Shape
{
    /**
     * @param array{
     *     AccessLogConfig?: AccessLogConfig|null,
     *     EnvironmentAliasConfig?: EnvironmentAliasConfig|null,
     *     SkewProtectionConfig?: SkewProtectionConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
