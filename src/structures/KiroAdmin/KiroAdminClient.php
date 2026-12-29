<?php

namespace Sunaoka\Aws\Structures\KiroAdmin;

class KiroAdminClient extends \Aws\KiroAdmin\KiroAdminClient
{
    use BatchDescribeGroups\BatchDescribeGroupsTrait;
    use BatchDescribeUsers\BatchDescribeUsersTrait;
    use CreateAssignment\CreateAssignmentTrait;
    use CreateProfile\CreateProfileTrait;
    use DeleteAssignment\DeleteAssignmentTrait;
    use DeleteProfile\DeleteProfileTrait;
    use GetPaymentModelEligibility\GetPaymentModelEligibilityTrait;
    use ListAssignments\ListAssignmentsTrait;
    use ListCreditPurchases\ListCreditPurchasesTrait;
    use ListGroups\ListGroupsTrait;
    use ListProfiles\ListProfilesTrait;
    use ListUsageLimits\ListUsageLimitsTrait;
    use ListUsers\ListUsersTrait;
    use SetUsageLimit\SetUsageLimitTrait;
    use UpdateAssignment\UpdateAssignmentTrait;
    use UpdateProfile\UpdateProfileTrait;
}
