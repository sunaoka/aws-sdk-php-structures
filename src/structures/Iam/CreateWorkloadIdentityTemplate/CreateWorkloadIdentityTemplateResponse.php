<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityTemplate;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $Name
 * @property string $TemplateId
 * @property string|null $Description
 * @property 'ACCOUNT'|'ORGANIZATION' $ResourceScope
 * @property string $Arn
 * @property string $WorkloadIdentityProviderArn
 * @property string|null $PathPrefix
 * @property string $PathPattern
 * @property string|null $AttestationPolicy
 * @property list<Shapes\Tag>|null $Tags
 * @property \Aws\Api\DateTimeResult $CreateDate
 */
class CreateWorkloadIdentityTemplateResponse extends Response
{
}
