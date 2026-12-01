<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AccessLogConfigRequest|null $AccessLogConfig
 * @property EnvironmentAliasConfig|null $EnvironmentAliasConfig
 * @property SkewProtectionConfig|null $SkewProtectionConfig
 */
class EnvironmentUpdateWebConfigRequest extends Shape
{
    /**
     * @param array{
     *     AccessLogConfig?: AccessLogConfigRequest|null,
     *     EnvironmentAliasConfig?: EnvironmentAliasConfig|null,
     *     SkewProtectionConfig?: SkewProtectionConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
