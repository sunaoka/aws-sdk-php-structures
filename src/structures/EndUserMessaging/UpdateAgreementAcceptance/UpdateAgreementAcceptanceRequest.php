<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\UpdateAgreementAcceptance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $acceptanceId
 * @property 'ACCEPTED'|'WITHDRAWN'|'REVOKED'|null $acceptanceStatus
 * @property string|null $acceptedAgreementVersion
 */
class UpdateAgreementAcceptanceRequest extends Request
{
    /**
     * @param array{
     *     acceptanceId: string,
     *     acceptanceStatus?: 'ACCEPTED'|'WITHDRAWN'|'REVOKED'|null,
     *     acceptedAgreementVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
