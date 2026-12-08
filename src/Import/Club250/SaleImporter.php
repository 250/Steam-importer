<?php
declare(strict_types=1);

namespace ScriptFUSION\Steam250\Import\Club250;

use Doctrine\DBAL\Connection;
use Psr\Log\LoggerInterface;
use ScriptFUSION\Porter\Import\Import;
use ScriptFUSION\Porter\Porter;

final readonly class SaleImporter
{
    public function __construct(
        private Porter $porter,
        private Connection $database,
        private LoggerInterface $logger
    ) {
    }

    public function import(string $apiToken): void
    {
        $this->logger->info('Begin importing sale from Club 250.');

        // Fetch first so an upstream failure retains the last known sale.
        $sale = iterator_to_array($this->porter->import(new Import(new GetClub250Sale($apiToken))));

        $this->database->transactional(function () use ($sale): void {
            $this->database->executeStatement('DELETE FROM c250_sale');

            if (count($sale)) {
                $this->database->executeStatement(
                    'INSERT INTO c250_sale (name, start, end) VALUES (:name, :start, :end)',
                    $sale[0],
                );
                $this->logger->info(sprintf('Imported %s.', $sale[0]['name']));
            }
        });

        $this->logger->info('Finished importing sale.');
    }
}
