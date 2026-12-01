<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAccessControl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Unit|null $AnyAuthenticatedUser
 * @property list<AccessRuleCondition>|null $UserClaims
 */
class AccessControlRule extends Shape
{
    /**
     * @param array{
     *     AnyAuthenticatedUser?: Unit|null,
     *     UserClaims?: list<AccessRuleCondition>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
