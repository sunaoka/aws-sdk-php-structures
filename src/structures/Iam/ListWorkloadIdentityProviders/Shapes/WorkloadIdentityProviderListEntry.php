<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviders\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Arn
 * @property string $ProviderName
 * @property string $ProviderId
 * @property 'ACCOUNT'|'ORGANIZATION' $ResourceScope
 * @property 'NONE'|'SPIFFE' $Scheme
 * @property string|null $Description
 * @property string|null $WorkloadIdentityDomain
 * @property \Aws\Api\DateTimeResult $CreateDate
 */
class WorkloadIdentityProviderListEntry extends Shape
{
    /**
     * @param array{
     *     Arn: string,
     *     ProviderName: string,
     *     ProviderId: string,
     *     ResourceScope: 'ACCOUNT'|'ORGANIZATION',
     *     Scheme: 'NONE'|'SPIFFE',
     *     Description?: string|null,
     *     WorkloadIdentityDomain?: string|null,
     *     CreateDate: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
