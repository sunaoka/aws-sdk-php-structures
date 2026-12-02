<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\DeletePolicyEngine;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $policyEngineId
 * @property string $name
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string $policyEngineArn
 * @property 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED' $status
 * @property string|null $encryptionKeyArn
 * @property string|null $description
 * @property list<string> $statusReasons
 * @property array<string, Shapes\PolicyInformationProviderConfiguration>|null $policyInformationProviderConfiguration
 */
class DeletePolicyEngineResponse extends Response
{
}
