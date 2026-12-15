<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTestTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $name
 * @property string $description
 * @property 'MULTI_REGION'|'AVAILABILITY_ZONE'|'REGION' $testBoundary
 * @property 'RTO'|'SUSTAINED_HEALTH' $evaluationCriteria
 * @property list<Shapes\TestTemplateActionInput> $actions
 * @property array<string, string>|null $tags
 * @property bool|null $sharingEnabled
 * @property string|null $clientToken
 */
class CreateTestTemplateRequest extends Request
{
    /**
     * @param array{
     *     name: string,
     *     description: string,
     *     testBoundary: 'MULTI_REGION'|'AVAILABILITY_ZONE'|'REGION',
     *     evaluationCriteria: 'RTO'|'SUSTAINED_HEALTH',
     *     actions: list<Shapes\TestTemplateActionInput>,
     *     tags?: array<string, string>|null,
     *     sharingEnabled?: bool|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
