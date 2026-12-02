<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\ListRegistryRecords\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $registryArn
 * @property string $recordArn
 * @property string $recordId
 * @property string $name
 * @property string|null $displayName
 * @property string|null $description
 * @property 'MCP'|'AGENT'|'CUSTOM'|'SKILL'|'GATEWAY'|'WEB_BOT' $recordType
 * @property string $recordVersion
 * @property 'DRAFT'|'PENDING_APPROVAL'|'APPROVED'|'REJECTED'|'DEPRECATED'|'CREATING'|'UPDATING'|'CREATE_FAILED'|'UPDATE_FAILED'|'CREATE_PENDING_AUTH'|'UPDATE_PENDING_AUTH' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property bool|null $createdByAutoDetection
 * @property string|null $createdBy
 * @property list<ProvenanceSummary>|null $provenanceSummaryList
 * @property RegistryRecordPublisherAssociation|null $publisherAssociation
 * @property 'COMPLIANT'|'NON_COMPLIANT'|null $customMetadataSchemaComplianceStatus
 * @property 'QUARANTINING'|'QUARANTINED'|'UNQUARANTINING'|null $quarantineStatus
 */
class RegistryRecordSummary extends Shape
{
    /**
     * @param array{
     *     registryArn: string,
     *     recordArn: string,
     *     recordId: string,
     *     name: string,
     *     displayName?: string|null,
     *     description?: string|null,
     *     recordType: 'MCP'|'AGENT'|'CUSTOM'|'SKILL'|'GATEWAY'|'WEB_BOT',
     *     recordVersion: string,
     *     status: 'DRAFT'|'PENDING_APPROVAL'|'APPROVED'|'REJECTED'|'DEPRECATED'|'CREATING'|'UPDATING'|'CREATE_FAILED'|'UPDATE_FAILED'|'CREATE_PENDING_AUTH'|'UPDATE_PENDING_AUTH',
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     createdByAutoDetection?: bool|null,
     *     createdBy?: string|null,
     *     provenanceSummaryList?: list<ProvenanceSummary>|null,
     *     publisherAssociation?: RegistryRecordPublisherAssociation|null,
     *     customMetadataSchemaComplianceStatus?: 'COMPLIANT'|'NON_COMPLIANT'|null,
     *     quarantineStatus?: 'QUARANTINING'|'QUARANTINED'|'UNQUARANTINING'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
