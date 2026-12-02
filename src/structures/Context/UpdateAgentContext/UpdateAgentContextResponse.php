<?php

namespace Sunaoka\Aws\Structures\Context\UpdateAgentContext;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property string $name
 * @property string|null $description
 * @property 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'FAILED' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property list<Shapes\ConnectionMapping>|null $connectionMappings
 * @property Shapes\EncryptionConfig $encryptionConfig
 * @property Shapes\TraceAnalysisConfig|null $traceAnalysisConfig
 * @property Shapes\WorkforceSignInConfig|null $workforceSignInConfig
 * @property Shapes\EntityResolutionConfig|null $entityResolutionConfig
 * @property string|null $mcpServerUrl
 * @property list<Shapes\TrustedIdentitySource>|null $trustedIdentitySources
 */
class UpdateAgentContextResponse extends Response
{
}
