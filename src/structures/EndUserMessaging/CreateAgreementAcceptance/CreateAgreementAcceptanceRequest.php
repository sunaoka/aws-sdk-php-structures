<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\CreateAgreementAcceptance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agreementName
 * @property list<Shapes\Tag>|null $tags
 */
class CreateAgreementAcceptanceRequest extends Request
{
    /**
     * @param array{
     *     agreementName: string,
     *     tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
