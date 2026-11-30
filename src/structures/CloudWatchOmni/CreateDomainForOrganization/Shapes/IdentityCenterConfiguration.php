<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateDomainForOrganization\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $identityCenterInstanceArn
 * @property IdentityCenterCrossRegionConfiguration|null $crossRegionConfiguration
 */
class IdentityCenterConfiguration extends Shape
{
    /**
     * @param array{
     *     identityCenterInstanceArn?: string|null,
     *     crossRegionConfiguration?: IdentityCenterCrossRegionConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
