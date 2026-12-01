<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListPlanViolations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'APP_LIMIT'|'ENVIRONMENT_LIMIT'|'BACKEND_LIMIT'|'BRANCH_LIMIT'|'BRANCH_STORAGE_LIMIT'|'DATABASE_MAX_CAPACITY_LIMIT'|'DATABASE_BACKUP_RETENTION_LIMIT'|'GRADUAL_DEPLOY'|'VPC_BINDING'|'OIDC' $Code
 * @property string|null $Message
 * @property list<RegionLimit>|null $RegionLimits
 * @property list<AppLimit>|null $AppLimits
 * @property list<ViolationResource>|null $Resources
 */
class PlanViolation extends Shape
{
    /**
     * @param array{
     *     Code: 'APP_LIMIT'|'ENVIRONMENT_LIMIT'|'BACKEND_LIMIT'|'BRANCH_LIMIT'|'BRANCH_STORAGE_LIMIT'|'DATABASE_MAX_CAPACITY_LIMIT'|'DATABASE_BACKUP_RETENTION_LIMIT'|'GRADUAL_DEPLOY'|'VPC_BINDING'|'OIDC',
     *     Message?: string|null,
     *     RegionLimits?: list<RegionLimit>|null,
     *     AppLimits?: list<AppLimit>|null,
     *     Resources?: list<ViolationResource>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
