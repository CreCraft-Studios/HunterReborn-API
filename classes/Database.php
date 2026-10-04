<?php

    class DB {
        private static ?PDO $_pdo=null;

        private static function connect(): PDO {
            if (self::$_pdo == null) {
                self::$_pdo = new PDO("mysql:host={$_ENV['MYSQL_HOST']};dbname={$_ENV['MYSQL_DATABASE']};charset=utf8", $_ENV['MYSQL_USERNAME'], $_ENV['MYSQL_PWD']);
                self::$_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$_pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            }

            return self::$_pdo;
        }

        public static function isPregMatch(string $value): string {
            $cleanedValue = ltrim($value, ":");

            if (!preg_match('/^[a-zA-Z0-9_]+$/', $cleanedValue))
                throw new InvalidArgumentException("Value is not valid. Must contain only a-z A-Z 0-9 _");

            return $cleanedValue;
        }

        public static function query(string $query, array $params=[]) {
            $pdo = self::connect();
            $statement = $pdo->prepare($query);
            $statement->execute($params);

            if (str_starts_with(strtoupper(trim($query)), 'SELECT')) {
                $data = $statement->fetchAll(PDO::FETCH_ASSOC);
                return $data;
            }
        }

        public static function queryAll(string $query, array $params=[], array $keys=[], array $single=[]) {
            $pdo = self::connect();
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);

            try {
                $statement = $pdo->prepare($query);
                $statement->execute($params);

                $results=[];
                $idx=0;

                do {
                    $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

                    if (in_array($keys[$idx], $single, true))
                        $results[$keys[$idx]] = $rows[0] ?? null;
                    else
                        $results[$keys[$idx]] = $rows;

                    $idx++;
                } while ($statement->nextRowset());

                return $results;
            } finally {
                $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            }
        }

        public static function begin_transaction(): void {
            self::connect()->beginTransaction();
        }

        public static function commit(): void {
            self::connect()->commit();
        }

        public static function rollback(): void {
            self::connect()->rollback();
        }

        public static function last_insert_id(): string {
            return self::connect()->lastInsertId();
        }
    }

?>