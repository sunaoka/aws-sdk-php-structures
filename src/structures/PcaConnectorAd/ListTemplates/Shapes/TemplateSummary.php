<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\ListTemplates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Arn
 * @property string|null $ConnectorArn
 * @property TemplateDefinition|null $Definition
 * @property string|null $Name
 * @property string|null $ObjectIdentifier
 * @property int|null $PolicySchema
 * @property 'ACTIVE'|'DELETING'|null $Status
 * @property TemplateRevision|null $Revision
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class TemplateSummary extends Shape
{
    /**
     * @param array{
     *     Arn?: string|null,
     *     ConnectorArn?: string|null,
     *     Definition?: TemplateDefinition|null,
     *     Name?: string|null,
     *     ObjectIdentifier?: string|null,
     *     PolicySchema?: int|null,
     *     Status?: 'ACTIVE'|'DELETING'|null,
     *     Revision?: TemplateRevision|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
