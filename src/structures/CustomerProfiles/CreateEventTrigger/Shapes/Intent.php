<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\CreateEventTrigger\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'DEFAULT' $IntentDomain
 * @property 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT' $Type
 */
class Intent extends Shape
{
    /**
     * @param array{
     *     IntentDomain: 'DEFAULT',
     *     Type: 'PRICE_SENSITIVITY'|'WEB_SESSION_SUMMARY'|'UPGRADE_UPSELL_PROPENSITY'|'LAST_SEARCH_INTENT'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
