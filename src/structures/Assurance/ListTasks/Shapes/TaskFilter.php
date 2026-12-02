<?php

namespace Sunaoka\Aws\Structures\Assurance\ListTasks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'framework'|'framework-version'|'control-id'|'task-id'|'status'|'priority'|'assessment-id' $name
 * @property list<string> $values
 */
class TaskFilter extends Shape
{
    /**
     * @param array{
     *     name: 'framework'|'framework-version'|'control-id'|'task-id'|'status'|'priority'|'assessment-id',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
