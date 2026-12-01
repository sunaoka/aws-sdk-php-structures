<?php

namespace Sunaoka\Aws\Structures\BedrockAgent\UpdateKnowledgeBase;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $knowledgeBaseId
 * @property string $name
 * @property string|null $description
 * @property string $roleArn
 * @property Shapes\KnowledgeBaseConfiguration $knowledgeBaseConfiguration
 * @property Shapes\StorageConfiguration|null $storageConfiguration
 * @property list<Shapes\MetadataConfiguration>|null $metadataConfigurations
 * @property 'API_INPUT_ONLY'|'IDENTITY_ENHANCED_SESSION_ELSE_API_INPUT'|'IDENTITY_ENHANCED_SESSION'|null $userContextModeForRetrieval
 * @property list<Shapes\TrustedIdentitySource>|null $trustedIdentitySources
 */
class UpdateKnowledgeBaseRequest extends Request
{
    /**
     * @param array{
     *     knowledgeBaseId: string,
     *     name: string,
     *     description?: string|null,
     *     roleArn: string,
     *     knowledgeBaseConfiguration: Shapes\KnowledgeBaseConfiguration,
     *     storageConfiguration?: Shapes\StorageConfiguration|null,
     *     metadataConfigurations?: list<Shapes\MetadataConfiguration>|null,
     *     userContextModeForRetrieval?: 'API_INPUT_ONLY'|'IDENTITY_ENHANCED_SESSION_ELSE_API_INPUT'|'IDENTITY_ENHANCED_SESSION'|null,
     *     trustedIdentitySources?: list<Shapes\TrustedIdentitySource>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
