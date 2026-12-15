<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListTestTemplates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $testTemplateArn
 * @property string $name
 * @property string $description
 * @property 'MULTI_REGION'|'AVAILABILITY_ZONE'|'REGION'|null $testBoundary
 * @property string|null $latestVersion
 * @property 'AWS'|'SELF'|'CROSS_ACCOUNT'|null $source
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property bool|null $sharingEnabled
 * @property string|null $organizationId
 */
class TestTemplateSummary extends Shape
{
    /**
     * @param array{
     *     testTemplateArn: string,
     *     name: string,
     *     description: string,
     *     testBoundary?: 'MULTI_REGION'|'AVAILABILITY_ZONE'|'REGION'|null,
     *     latestVersion?: string|null,
     *     source?: 'AWS'|'SELF'|'CROSS_ACCOUNT'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     sharingEnabled?: bool|null,
     *     organizationId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
