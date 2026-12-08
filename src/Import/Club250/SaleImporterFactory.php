<?php
declare(strict_types=1);

namespace ScriptFUSION\Steam250\Import\Club250;

use ScriptFUSION\Steam250\Database\DatabaseFactory;
use ScriptFUSION\Steam250\Log\LoggerFactory;
use ScriptFUSION\Steam250\PorterFactory;

final class SaleImporterFactory
{
    public function create(string $databasePath = 'steam.sqlite'): SaleImporter
    {
        return new SaleImporter(
            (new PorterFactory)->create(),
            (new DatabaseFactory)->create($databasePath),
            (new LoggerFactory)->create('Sale Importer', false),
        );
    }
}
