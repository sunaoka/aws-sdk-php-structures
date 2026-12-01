<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\PutIntentDefinition;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DomainName
 * @property 'DEFAULT' $IntentDomain
 * @property list<Shapes\IntentConfig> $Intents
 * @property array<string, string>|null $Tags
 */
class PutIntentDefinitionRequest extends Request
{
    /**
     * @param array{
     *     DomainName: string,
     *     IntentDomain: 'DEFAULT',
     *     Intents: list<Shapes\IntentConfig>,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
