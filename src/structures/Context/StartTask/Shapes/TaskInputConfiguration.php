<?php

namespace Sunaoka\Aws\Structures\Context\StartTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ImportDataDictionaryTaskConfiguration|null $importDataDictionary
 * @property ImportVerifiedQueriesTaskConfiguration|null $importVerifiedQueries
 * @property ImportOntologyTaskConfiguration|null $importOntology
 */
class TaskInputConfiguration extends Shape
{
    /**
     * @param array{
     *     importDataDictionary?: ImportDataDictionaryTaskConfiguration|null,
     *     importVerifiedQueries?: ImportVerifiedQueriesTaskConfiguration|null,
     *     importOntology?: ImportOntologyTaskConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
