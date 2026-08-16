<?php

    class DB {
        private static ?PDO $_pdo=null;

        private static function connect(): PDO {
            if (self::$_pdo == null) {
                self::$_pdo = new PDO("mysql:host={$_ENV['MYSQL_HOST']};dbname={$_ENV['MYSQL_DATABASE']};charset=utf8", $_ENV['MYSQL_USERNAME'], $_ENV['MYSQL_PWD']);
                self::$_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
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

            if (explode(' ', $query)[0] == 'SELECT') {
                $data = $statement->fetchAll(PDO::FETCH_ASSOC);
                return $data;
            }
        }
    }

?>