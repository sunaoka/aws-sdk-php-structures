<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\ListIntentTypes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DEFAULT' $IntentDomain
 * @property list<IntentTypeInfo> $Types
 */
class IntentTypeGroup extends Shape
{
    /**
     * @param array{
     *     IntentDomain: 'DEFAULT',
     *     Types: list<IntentTypeInfo>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
