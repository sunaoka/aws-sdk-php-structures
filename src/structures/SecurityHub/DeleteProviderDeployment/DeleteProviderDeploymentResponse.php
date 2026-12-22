<?php

namespace Sunaoka\Aws\Structures\SecurityHub\DeleteProviderDeployment;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $DeploymentId
 * @property string $DeploymentArn
 * @property 'CAPABILITY_PROVISIONING_IN_PROGRESS'|'CAPABILITY_PROVISIONING_COMPLETED'|'CAPABILITY_PROVISIONING_FAILED'|'PENDING_DEPLOYMENT'|'DEPLOYING'|'DEPLOY_FAILED'|'DEPLOYED'|'DELETING'|'DELETE_FAILED'|'DELETED' $DeploymentStatus
 * @property string|null $DeploymentStatusReason
 */
class DeleteProviderDeploymentResponse extends Response
{
}
