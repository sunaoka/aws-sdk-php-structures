<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\GetIntentDefinition;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property 'DEFAULT' $IntentDomain
 */
class GetIntentDefinitionRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     IntentDomain: 'DEFAULT'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
