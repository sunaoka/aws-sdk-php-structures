<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $spaceId
 * @property string $name
 * @property string|null $description
 * @property Shapes\SloServiceAttributes $serviceAttributes
 * @property Shapes\Sli $sli
 * @property Shapes\SloObjective $objective
 * @property array<string, string>|null $tags
 * @property string|null $clientToken
 */
class CreateOmniSloRequest extends Request
{
    /**
     * @param array{
     *     spaceId: string,
     *     name: string,
     *     description?: string|null,
     *     serviceAttributes: Shapes\SloServiceAttributes,
     *     sli: Shapes\Sli,
     *     objective: Shapes\SloObjective,
     *     tags?: array<string, string>|null,
     *     clientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
