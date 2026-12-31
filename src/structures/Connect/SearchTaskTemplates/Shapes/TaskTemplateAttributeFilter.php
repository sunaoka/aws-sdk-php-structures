<?php

namespace Sunaoka\Aws\Structures\Connect\SearchTaskTemplates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<TaskTemplateAttributeAndCondition>|null $OrConditions
 * @property TaskTemplateAttributeAndCondition|null $AndCondition
 * @property TagCondition|null $TagCondition
 */
class TaskTemplateAttributeFilter extends Shape
{
    /**
     * @param array{
     *     OrConditions?: list<TaskTemplateAttributeAndCondition>|null,
     *     AndCondition?: TaskTemplateAttributeAndCondition|null,
     *     TagCondition?: TagCondition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
