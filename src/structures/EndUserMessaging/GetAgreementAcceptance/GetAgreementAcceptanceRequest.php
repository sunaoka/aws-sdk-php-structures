<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\GetAgreementAcceptance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $acceptanceId
 * @property bool|null $includeAgreement
 */
class GetAgreementAcceptanceRequest extends Request
{
    /**
     * @param array{
     *     acceptanceId: string,
     *     includeAgreement?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
