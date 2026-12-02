<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProvider;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $Arn
 * @property 'ACCOUNT'|'ORGANIZATION' $ResourceScope
 * @property string $ProviderName
 * @property string $ProviderId
 * @property string|null $Description
 * @property 'NONE'|'SPIFFE' $Scheme
 * @property string|null $WorkloadIdentityDomain
 * @property Shapes\WorkloadIdentityOutboundSigners|null $OutboundSigners
 * @property list<Shapes\Tag>|null $Tags
 * @property \Aws\Api\DateTimeResult $CreateDate
 */
class CreateWorkloadIdentityProviderResponse extends Response
{
}
