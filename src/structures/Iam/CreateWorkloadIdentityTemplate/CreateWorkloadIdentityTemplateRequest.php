<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $Name
 * @property string|null $Description
 * @property 'ACCOUNT'|'ORGANIZATION'|null $ResourceScope
 * @property string|null $WorkloadIdentityProviderArn
 * @property string|null $PathPrefix
 * @property string|null $PathPattern
 * @property string|null $AttestationPolicy
 * @property list<Shapes\Tag>|null $Tags
 * @property Shapes\WorkloadIdentityTemplateDefinitionType|null $TemplateDefinition
 */
class CreateWorkloadIdentityTemplateRequest extends Request
{
    /**
     * @param array{
     *     Name?: string|null,
     *     Description?: string|null,
     *     ResourceScope?: 'ACCOUNT'|'ORGANIZATION'|null,
     *     WorkloadIdentityProviderArn?: string|null,
     *     PathPrefix?: string|null,
     *     PathPattern?: string|null,
     *     AttestationPolicy?: string|null,
     *     Tags?: list<Shapes\Tag>|null,
     *     TemplateDefinition?: Shapes\WorkloadIdentityTemplateDefinitionType|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
