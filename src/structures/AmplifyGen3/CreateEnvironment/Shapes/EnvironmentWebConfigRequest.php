<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EnvironmentAliasConfig|null $EnvironmentAliasConfig
 * @property SkewProtectionConfig|null $SkewProtectionConfig
 */
class EnvironmentWebConfigRequest extends Shape
{
    /**
     * @param array{
     *     EnvironmentAliasConfig?: EnvironmentAliasConfig|null,
     *     SkewProtectionConfig?: SkewProtectionConfig|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
