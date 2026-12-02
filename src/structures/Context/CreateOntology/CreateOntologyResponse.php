<?php

namespace Sunaoka\Aws\Structures\Context\CreateOntology;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $id
 * @property string $arn
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string|null $name
 * @property string|null $description
 * @property string|null $version
 * @property list<Shapes\OntologyValidationIssue>|null $validationIssues
 */
class CreateOntologyResponse extends Response
{
}
