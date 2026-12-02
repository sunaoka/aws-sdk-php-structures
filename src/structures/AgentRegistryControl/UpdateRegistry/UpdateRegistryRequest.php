<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistry;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $registryId
 * @property string|null $name
 * @property Shapes\UpdatedDescription|null $description
 * @property Shapes\UpdatedDiscoveryConfiguration|null $discoveryConfiguration
 * @property Shapes\UpdatedApprovalConfiguration|null $approvalConfiguration
 * @property Shapes\UpdatedCustomMetadataSchemaConfiguration|null $customMetadataSchemaConfiguration
 * @property Shapes\UpdatedAutoDetectionConfiguration|null $autoDetectionConfiguration
 * @property Shapes\RecordVisibilityConfigurationUpdate|null $recordVisibilityConfiguration
 */
class UpdateRegistryRequest extends Request
{
    /**
     * @param array{
     *     registryId: string,
     *     name?: string|null,
     *     description?: Shapes\UpdatedDescription|null,
     *     discoveryConfiguration?: Shapes\UpdatedDiscoveryConfiguration|null,
     *     approvalConfiguration?: Shapes\UpdatedApprovalConfiguration|null,
     *     customMetadataSchemaConfiguration?: Shapes\UpdatedCustomMetadataSchemaConfiguration|null,
     *     autoDetectionConfiguration?: Shapes\UpdatedAutoDetectionConfiguration|null,
     *     recordVisibilityConfiguration?: Shapes\RecordVisibilityConfigurationUpdate|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
