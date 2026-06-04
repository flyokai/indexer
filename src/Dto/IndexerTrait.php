<?php

namespace Flyokai\Indexer\Dto;

trait IndexerTrait
{
    use \Flyokai\DataMate\Helper\DtoTrait {
        toDbRow as protected traitToDbRow;
    }
    use \Flyokai\DataMate\Helper\HasId;
    use \Flyokai\DataMate\Helper\HasAltId;

    public function toDbRow(): array
    {
        $dbRow = $this->traitToDbRow();
        return $dbRow;
    }

    private static string $type = 'indexer';
    private static string $idKey = 'indexer_id';

    protected static ?array $altIdKeys=null;
    public static function altIdKeys(): array
    {
        return self::$altIdKeys ??= self::prepareAltIdKeys(['indexer_code']);
    }
}
