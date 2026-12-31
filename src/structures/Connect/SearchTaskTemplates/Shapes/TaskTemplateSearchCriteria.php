<?php

namespace Sunaoka\Aws\Structures\Connect\SearchTaskTemplates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<TaskTemplateSearchCriteria>|null $OrConditions
 * @property list<TaskTemplateSearchCriteria>|null $AndConditions
 * @property StringCondition|null $StringCondition
 */
class TaskTemplateSearchCriteria extends Shape
{
    /**
     * @param array{
     *     OrConditions?: list<TaskTemplateSearchCriteria>|null,
     *     AndConditions?: list<TaskTemplateSearchCriteria>|null,
     *     StringCondition?: StringCondition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
