<?php

namespace Sunaoka\Aws\Structures\Sts\GetTrustBundles\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $TrustDomain
 * @property string $Bundle
 */
class TrustBundleEntry extends Shape
{
    /**
     * @param array{
     *     TrustDomain: string,
     *     Bundle: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
