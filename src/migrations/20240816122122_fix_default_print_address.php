<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class FixDefaultPrintAddress extends AbstractMigration
{
    public function up(): void
    {
        $sql = <<<SQL
            UPDATE addresses
            SET `is_default` = false
            WHERE type = 'print'
        SQL;

        $this->execute($sql);

        $sql = <<<SQL
            UPDATE addresses
            JOIN (
                SELECT id
                FROM (
                    SELECT
                        id,
                        ROW_NUMBER() OVER (
                            PARTITION BY user_id
                            ORDER BY updated_at DESC, id DESC
                        ) AS rn
                    FROM addresses
                    WHERE type = 'print'
                        AND deleted_at IS NULL
                ) AS ranked_addresses
                WHERE rn = 1
            ) AS latest_addresses ON latest_addresses.id = addresses.id
            SET addresses.is_default = true;
        SQL;

        $this->execute($sql);
    }

    public function down(): void
    {
        $sql = <<<SQL
            UPDATE addresses
            SET `is_default` = false
            WHERE type = 'print'
        SQL;

        $this->execute($sql);
    }
}
