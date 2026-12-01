<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\PutIntentDefinition;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $DomainName
 * @property 'DEFAULT' $IntentDomain
 * @property string $IntentDefinitionArn
 * @property list<Shapes\IntentConfig> $Intents
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $LastUpdatedAt
 * @property array<string, string>|null $Tags
 */
class PutIntentDefinitionResponse extends Response
{
}
