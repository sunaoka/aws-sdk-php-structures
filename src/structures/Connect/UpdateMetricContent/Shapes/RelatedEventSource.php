<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateMetricContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Alias
 * @property string|null $ParentAlias
 * @property string $Relationship
 * @property 'TO_ONE'|'TO_MANY'|null $RelationshipCardinality
 * @property list<RelatedEventSourceCondition>|null $Conditions
 * @property RelationshipCardinalityReduction|null $RelationshipCardinalityReduction
 */
class RelatedEventSource extends Shape
{
    /**
     * @param array{
     *     Alias: string,
     *     ParentAlias?: string|null,
     *     Relationship: string,
     *     RelationshipCardinality?: 'TO_ONE'|'TO_MANY'|null,
     *     Conditions?: list<RelatedEventSourceCondition>|null,
     *     RelationshipCardinalityReduction?: RelationshipCardinalityReduction|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
