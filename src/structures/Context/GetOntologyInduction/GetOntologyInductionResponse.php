<?php

namespace Sunaoka\Aws\Structures\Context\GetOntologyInduction;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property 'INDUCING'|'DRAFT'|'FAILED'|'CANCELLED' $status
 * @property Shapes\OntologyInductionFailure|null $failure
 * @property string|null $ontologyName
 * @property string|null $ontologyDescription
 * @property string|null $ontologyId
 * @property string|null $ontologyArn
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string|null $seedOntologyId
 * @property string|null $prompt
 * @property Shapes\OntologyInductionInputConfigSummary|null $inputConfig
 */
class GetOntologyInductionResponse extends Response
{
}
