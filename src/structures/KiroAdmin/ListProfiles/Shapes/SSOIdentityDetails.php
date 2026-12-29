<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListProfiles\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $instanceArn
 * @property string|null $ssoRegion
 */
class SSOIdentityDetails extends Shape
{
    /**
     * @param array{
     *     instanceArn: string,
     *     ssoRegion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
