<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\GetIntentDefinition;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $DomainName
 * @property 'DEFAULT' $IntentDomain
 * @property list<Shapes\IntentConfig> $Intents
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $LastUpdatedAt
 */
class GetIntentDefinitionResponse extends Response
{
}
