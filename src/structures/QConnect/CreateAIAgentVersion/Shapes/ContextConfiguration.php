<?php

namespace Sunaoka\Aws\Structures\QConnect\CreateAIAgentVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<ContextConfigurationEntry> $entries
 * @property int<1, 200000>|null $maxMergedContextCharacters
 */
class ContextConfiguration extends Shape
{
    /**
     * @param array{
     *     entries: list<ContextConfigurationEntry>,
     *     maxMergedContextCharacters?: int<1, 200000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
