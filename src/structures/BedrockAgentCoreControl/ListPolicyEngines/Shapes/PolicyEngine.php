<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\ListPolicyEngines\Shapes;

use Sunaoka\Aws\Structures\Shape;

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
 * @property array<string, PolicyInformationProviderConfiguration>|null $policyInformationProviderConfiguration
 */
class PolicyEngine extends Shape
{
    /**
     * @param array{
     *     policyEngineId: string,
     *     name: string,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     policyEngineArn: string,
     *     status: 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'CREATE_FAILED'|'UPDATE_FAILED'|'DELETE_FAILED',
     *     encryptionKeyArn?: string|null,
     *     description?: string|null,
     *     statusReasons: list<string>,
     *     policyInformationProviderConfiguration?: array<string, PolicyInformationProviderConfiguration>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
