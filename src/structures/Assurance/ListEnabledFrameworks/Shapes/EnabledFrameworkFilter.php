<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnabledFrameworks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'framework'|'framework-version'|'project'|'type' $name
 * @property list<string> $values
 */
class EnabledFrameworkFilter extends Shape
{
    /**
     * @param array{
     *     name: 'framework'|'framework-version'|'project'|'type',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
