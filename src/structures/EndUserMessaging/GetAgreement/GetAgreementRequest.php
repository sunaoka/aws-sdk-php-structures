<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\GetAgreement;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agreementName
 * @property string|null $agreementVersion
 */
class GetAgreementRequest extends Request
{
    /**
     * @param array{
     *     agreementName: string,
     *     agreementVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
