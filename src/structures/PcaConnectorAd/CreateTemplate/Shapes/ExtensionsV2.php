<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property KeyUsage $KeyUsage
 * @property ApplicationPolicies|null $ApplicationPolicies
 */
class ExtensionsV2 extends Shape
{
    /**
     * @param array{
     *     KeyUsage: KeyUsage,
     *     ApplicationPolicies?: ApplicationPolicies|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
