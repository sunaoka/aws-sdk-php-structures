<?php

namespace Sunaoka\Aws\Structures\BedrockAgent\CreateKnowledgeBase\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $knowledgeBaseId
 * @property string $name
 * @property string $knowledgeBaseArn
 * @property string|null $description
 * @property string $roleArn
 * @property KnowledgeBaseConfiguration $knowledgeBaseConfiguration
 * @property StorageConfiguration|null $storageConfiguration
 * @property 'CREATING'|'ACTIVE'|'DELETING'|'UPDATING'|'FAILED'|'DELETE_UNSUCCESSFUL'|'UPDATE_UNSUCCESSFUL' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property list<string>|null $failureReasons
 * @property list<MetadataConfiguration>|null $metadataConfigurations
 * @property 'API_INPUT_ONLY'|'IDENTITY_ENHANCED_SESSION_ELSE_API_INPUT'|'IDENTITY_ENHANCED_SESSION'|null $userContextModeForRetrieval
 * @property list<TrustedIdentitySource>|null $trustedIdentitySources
 */
class KnowledgeBase extends Shape
{
    /**
     * @param array{
     *     knowledgeBaseId: string,
     *     name: string,
     *     knowledgeBaseArn: string,
     *     description?: string|null,
     *     roleArn: string,
     *     knowledgeBaseConfiguration: KnowledgeBaseConfiguration,
     *     storageConfiguration?: StorageConfiguration|null,
     *     status: 'CREATING'|'ACTIVE'|'DELETING'|'UPDATING'|'FAILED'|'DELETE_UNSUCCESSFUL'|'UPDATE_UNSUCCESSFUL',
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     failureReasons?: list<string>|null,
     *     metadataConfigurations?: list<MetadataConfiguration>|null,
     *     userContextModeForRetrieval?: 'API_INPUT_ONLY'|'IDENTITY_ENHANCED_SESSION_ELSE_API_INPUT'|'IDENTITY_ENHANCED_SESSION'|null,
     *     trustedIdentitySources?: list<TrustedIdentitySource>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
