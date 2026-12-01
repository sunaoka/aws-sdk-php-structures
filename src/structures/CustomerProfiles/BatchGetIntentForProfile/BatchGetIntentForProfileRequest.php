<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\BatchGetIntentForProfile;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property 'DEFAULT' $IntentDomain
 * @property list<'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT'> $Intents
 * @property string $KeyName
 * @property list<string> $KeyValues
 */
class BatchGetIntentForProfileRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     IntentDomain: 'DEFAULT',
     *     Intents: list<'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT'>,
     *     KeyName: string,
     *     KeyValues: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
