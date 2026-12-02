<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ImportDataDictionaryTaskSummary|null $importDataDictionary
 * @property ImportVerifiedQueriesTaskSummary|null $importVerifiedQueries
 * @property ImportOntologyTaskSummary|null $importOntology
 */
class TaskInputConfigurationSummary extends Shape
{
    /**
     * @param array{
     *     importDataDictionary?: ImportDataDictionaryTaskSummary|null,
     *     importVerifiedQueries?: ImportVerifiedQueriesTaskSummary|null,
     *     importOntology?: ImportOntologyTaskSummary|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
