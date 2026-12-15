<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTestTemplateVersion;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $testTemplateArn
 * @property 'RTO'|'SUSTAINED_HEALTH'|null $evaluationCriteria
 * @property list<Shapes\TestTemplateActionInput>|null $actions
 * @property string|null $versionDescription
 * @property string|null $clientToken
 */
class CreateTestTemplateVersionRequest extends Request
{
    /**
     * @param array{
     *     testTemplateArn: string,
     *     evaluationCriteria?: 'RTO'|'SUSTAINED_HEALTH'|null,
     *     actions?: list<Shapes\TestTemplateActionInput>|null,
     *     versionDescription?: string|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
