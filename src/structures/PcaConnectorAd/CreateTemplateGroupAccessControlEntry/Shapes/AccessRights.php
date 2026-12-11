<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplateGroupAccessControlEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALLOW'|'DENY'|null $Enroll
 * @property 'ALLOW'|'DENY'|null $AutoEnroll
 */
class AccessRights extends Shape
{
    /**
     * @param array{
     *     Enroll?: 'ALLOW'|'DENY'|null,
     *     AutoEnroll?: 'ALLOW'|'DENY'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
