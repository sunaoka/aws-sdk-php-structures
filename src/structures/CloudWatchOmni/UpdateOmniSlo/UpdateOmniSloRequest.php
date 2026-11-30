<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateOmniSlo;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $spaceId
 * @property string $sloId
 * @property string|null $name
 * @property string|null $description
 * @property Shapes\SloServiceAttributes|null $serviceAttributes
 * @property Shapes\Sli|null $sli
 * @property Shapes\SloObjective|null $objective
 */
class UpdateOmniSloRequest extends Request
{
    /**
     * @param array{
     *     spaceId: string,
     *     sloId: string,
     *     name?: string|null,
     *     description?: string|null,
     *     serviceAttributes?: Shapes\SloServiceAttributes|null,
     *     sli?: Shapes\Sli|null,
     *     objective?: Shapes\SloObjective|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
