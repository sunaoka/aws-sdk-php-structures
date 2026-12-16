<?php

namespace Sunaoka\Aws\Structures\DevOpsAgent\UpdateAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentSpaceId
 * @property string $associationId
 * @property Shapes\ServiceConfiguration $configuration
 * @property array<'RELEASE_READINESS_REVIEW'|'RELEASE_READINESS_REVIEW_AUTOMATED_TESTING'|'CODE_CHANGE_RISK_ANALYSIS'|'CODE_CHANGE_RISK_ANALYSIS_AUTOMATED_TESTING', Shapes\CapabilityConfiguration>|null $capabilities
 * @property Shapes\NotificationPolicy|null $notificationPolicy
 */
class UpdateAssociationRequest extends Request
{
    /**
     * @param array{
     *     agentSpaceId: string,
     *     associationId: string,
     *     configuration: Shapes\ServiceConfiguration,
     *     capabilities?: array<'RELEASE_READINESS_REVIEW'|'RELEASE_READINESS_REVIEW_AUTOMATED_TESTING'|'CODE_CHANGE_RISK_ANALYSIS'|'CODE_CHANGE_RISK_ANALYSIS_AUTOMATED_TESTING', Shapes\CapabilityConfiguration>|null,
     *     notificationPolicy?: Shapes\NotificationPolicy|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
