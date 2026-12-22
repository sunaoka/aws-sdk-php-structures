<?php

namespace Sunaoka\Aws\Structures\SecurityHub\PutProviderParameters;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $MessageId
 * @property string $CustomerAccountId
 * @property 'ACKNOWLEDGED'|'IN_PROGRESS'|'COMPLETED'|'FAILED' $ProvisioningStatus
 * @property string|null $FailedReason
 * @property list<Shapes\ProviderParameter>|null $ProviderParameters
 * @property string|null $ClientToken
 */
class PutProviderParametersRequest extends Request
{
    /**
     * @param array{
     *     MessageId: string,
     *     CustomerAccountId: string,
     *     ProvisioningStatus: 'ACKNOWLEDGED'|'IN_PROGRESS'|'COMPLETED'|'FAILED',
     *     FailedReason?: string|null,
     *     ProviderParameters?: list<Shapes\ProviderParameter>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
