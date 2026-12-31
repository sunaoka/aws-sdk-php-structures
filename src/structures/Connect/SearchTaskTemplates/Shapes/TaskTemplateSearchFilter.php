<?php

namespace Sunaoka\Aws\Structures\Connect\SearchTaskTemplates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ControlPlaneAttributeFilter|null $AttributeFilter
 * @property TaskTemplateAttributeFilter|null $TaskTemplateAttributeFilter
 */
class TaskTemplateSearchFilter extends Shape
{
    /**
     * @param array{
     *     AttributeFilter?: ControlPlaneAttributeFilter|null,
     *     TaskTemplateAttributeFilter?: TaskTemplateAttributeFilter|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
