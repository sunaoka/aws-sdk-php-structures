<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateSupplyChainPolicyException\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ecosystem
 * @property string $name
 * @property string|null $version
 * @property string|null $versionRange
 */
class PackageIdentity extends Shape
{
    /**
     * @param array{
     *     ecosystem: string,
     *     name: string,
     *     version?: string|null,
     *     versionRange?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
