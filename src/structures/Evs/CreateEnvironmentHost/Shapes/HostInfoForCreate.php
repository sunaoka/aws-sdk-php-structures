<?php

namespace Sunaoka\Aws\Structures\Evs\CreateEnvironmentHost\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $hostName
 * @property string $keyName
 * @property 'i4i.metal'|'i7i.metal-24xl'|'i7i.metal-48xl'|'r7i.metal-24xl'|'r7i.metal-48xl'|'i7ie.metal-24xl' $instanceType
 * @property string|null $placementGroupId
 * @property string|null $dedicatedHostId
 */
class HostInfoForCreate extends Shape
{
    /**
     * @param array{
     *     hostName: string,
     *     keyName: string,
     *     instanceType: 'i4i.metal'|'i7i.metal-24xl'|'i7i.metal-48xl'|'r7i.metal-24xl'|'r7i.metal-48xl'|'i7ie.metal-24xl',
     *     placementGroupId?: string|null,
     *     dedicatedHostId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
