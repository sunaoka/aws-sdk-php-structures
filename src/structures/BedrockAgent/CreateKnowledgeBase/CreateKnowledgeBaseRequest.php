<?php

namespace Sunaoka\Aws\Structures\BedrockAgent\CreateKnowledgeBase;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property string $name
 * @property string|null $description
 * @property string $roleArn
 * @property Shapes\KnowledgeBaseConfiguration $knowledgeBaseConfiguration
 * @property Shapes\StorageConfiguration|null $storageConfiguration
 * @property 'API_INPUT_ONLY'|'IDENTITY_ENHANCED_SESSION_ELSE_API_INPUT'|'IDENTITY_ENHANCED_SESSION'|null $userContextModeForRetrieval
 * @property list<Shapes\TrustedIdentitySource>|null $trustedIdentitySources
 * @property array<string, string>|null $tags
 */
class CreateKnowledgeBaseRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     name: string,
     *     description?: string|null,
     *     roleArn: string,
     *     knowledgeBaseConfiguration: Shapes\KnowledgeBaseConfiguration,
     *     storageConfiguration?: Shapes\StorageConfiguration|null,
     *     userContextModeForRetrieval?: 'API_INPUT_ONLY'|'IDENTITY_ENHANCED_SESSION_ELSE_API_INPUT'|'IDENTITY_ENHANCED_SESSION'|null,
     *     trustedIdentitySources?: list<Shapes\TrustedIdentitySource>|null,
     *     tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
