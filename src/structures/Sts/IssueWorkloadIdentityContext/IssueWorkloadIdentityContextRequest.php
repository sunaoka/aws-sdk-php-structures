<?php

namespace Sunaoka\Aws\Structures\Sts\IssueWorkloadIdentityContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $WorkloadIdentityTemplateArn
 * @property string $AttestationDocument
 * @property string|null $TargetRoleArn
 * @property int<60, 300>|null $DurationSeconds
 * @property int<900, 43200>|null $SessionDurationSeconds
 */
class IssueWorkloadIdentityContextRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityTemplateArn?: string|null,
     *     AttestationDocument: string,
     *     TargetRoleArn?: string|null,
     *     DurationSeconds?: int<60, 300>|null,
     *     SessionDurationSeconds?: int<900, 43200>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
