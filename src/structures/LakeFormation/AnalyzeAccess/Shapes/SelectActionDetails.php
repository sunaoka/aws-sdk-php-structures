<?php

namespace Sunaoka\Aws\Structures\LakeFormation\AnalyzeAccess\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $AuthorizedColumns
 * @property RowFilter|null $RowFilter
 * @property list<CellFilter>|null $CellFilters
 */
class SelectActionDetails extends Shape
{
    /**
     * @param array{
     *     AuthorizedColumns?: list<string>|null,
     *     RowFilter?: RowFilter|null,
     *     CellFilters?: list<CellFilter>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
