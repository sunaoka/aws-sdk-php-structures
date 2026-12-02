<?php

namespace Sunaoka\Aws\Structures\Context\ExecuteSql\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property 'BOOLEAN'|'TINYINT'|'SMALLINT'|'INTEGER'|'BIGINT'|'REAL'|'DOUBLE'|'DECIMAL'|'VARCHAR'|'VARBINARY'|'DATE'|'TIME'|'TIMESTAMP'|'INTERVAL'|'ARRAY'|'STRUCT'|'MAP'|'UNKNOWN' $type
 * @property string $typeName
 * @property bool $nullable
 * @property int|null $precision
 * @property int|null $scale
 * @property string|null $timeZone
 */
class SqlColumnMetadata extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     type: 'BOOLEAN'|'TINYINT'|'SMALLINT'|'INTEGER'|'BIGINT'|'REAL'|'DOUBLE'|'DECIMAL'|'VARCHAR'|'VARBINARY'|'DATE'|'TIME'|'TIMESTAMP'|'INTERVAL'|'ARRAY'|'STRUCT'|'MAP'|'UNKNOWN',
     *     typeName: string,
     *     nullable: bool,
     *     precision?: int|null,
     *     scale?: int|null,
     *     timeZone?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
