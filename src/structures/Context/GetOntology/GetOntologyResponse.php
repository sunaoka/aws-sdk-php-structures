<?php

namespace Sunaoka\Aws\Structures\Context\GetOntology;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $arn
 * @property string $version
 * @property string|null $template
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $publishedAt
 * @property string|null $name
 * @property string|null $description
 * @property string|null $derivationVersion
 * @property string $id
 * @property 'DRAFT'|'PUBLISHED' $status
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string|null $ontologyInductionId
 * @property string|null $source
 * @property 'TURTLE'|null $sourceFormat
 * @property string|null $revisionId
 * @property list<Shapes\OntologyValidationIssue>|null $validationIssues
 */
class GetOntologyResponse extends Response
{
}
