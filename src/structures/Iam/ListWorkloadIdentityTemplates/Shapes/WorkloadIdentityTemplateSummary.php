<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityTemplates\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Name
 * @property string $Arn
 * @property string $WorkloadIdentityProviderArn
 * @property 'ACCOUNT'|'ORGANIZATION' $ResourceScope
 * @property string|null $Description
 * @property string|null $PathPrefix
 * @property string $PathPattern
 * @property \Aws\Api\DateTimeResult $CreateDate
 */
class WorkloadIdentityTemplateSummary extends Shape
{
    /**
     * @param array{
     *     Name: string,
     *     Arn: string,
     *     WorkloadIdentityProviderArn: string,
     *     ResourceScope: 'ACCOUNT'|'ORGANIZATION',
     *     Description?: string|null,
     *     PathPrefix?: string|null,
     *     PathPattern: string,
     *     CreateDate: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
