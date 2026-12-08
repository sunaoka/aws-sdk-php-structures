<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateTrainingPlan;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $TrainingPlanArn
 * @property 'Pending'|'Active'|'Scheduled'|'Expired'|'Failed' $Status
 * @property list<'training-job'|'hyperpod-cluster'|'endpoint'|'studio-apps'>|null $TargetResources
 * @property list<Shapes\ResourceAssociation>|null $ResourceAssociations
 */
class UpdateTrainingPlanResponse extends Response
{
}
