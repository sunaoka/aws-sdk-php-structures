<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\DeleteAgreementAcceptance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $acceptanceId
 */
class DeleteAgreementAcceptanceRequest extends Request
{
    /**
     * @param array{acceptanceId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
