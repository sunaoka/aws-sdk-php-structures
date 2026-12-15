<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTestTemplateVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $testTemplateArn
 * @property string $name
 * @property 'MULTI_REGION'|'AVAILABILITY_ZONE'|'REGION'|null $testBoundary
 * @property 'RTO'|'SUSTAINED_HEALTH'|null $evaluationCriteria
 * @property string|null $description
 * @property string|null $versionDescription
 * @property list<TestTemplateParameter>|null $parameters
 * @property list<TestAction>|null $actions
 * @property int|null $maxDurationInMinutes
 * @property string|null $version
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property \Aws\Api\DateTimeResult|null $versionCreatedAt
 * @property array<string, string>|null $tags
 * @property bool|null $sharingEnabled
 * @property string|null $organizationId
 */
class TestTemplate extends Shape
{
    /**
     * @param array{
     *     testTemplateArn: string,
     *     name: string,
     *     testBoundary?: 'MULTI_REGION'|'AVAILABILITY_ZONE'|'REGION'|null,
     *     evaluationCriteria?: 'RTO'|'SUSTAINED_HEALTH'|null,
     *     description?: string|null,
     *     versionDescription?: string|null,
     *     parameters?: list<TestTemplateParameter>|null,
     *     actions?: list<TestAction>|null,
     *     maxDurationInMinutes?: int|null,
     *     version?: string|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null,
     *     versionCreatedAt?: \Aws\Api\DateTimeResult|null,
     *     tags?: array<string, string>|null,
     *     sharingEnabled?: bool|null,
     *     organizationId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
