<?php
/**
 * Supabase HRMS - Database Configuration
 * Connects to Supabase PostgreSQL via PDO
 */

class Database {
    private static ?PDO $instance = null;

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $host = getenv('SUPABASE_DB_HOST') ?: 'aws-0-ap-south-1.pooler.supabase.com';
            $port = getenv('SUPABASE_DB_PORT') ?: '6543';
            $dbname = getenv('SUPABASE_DB_NAME') ?: 'postgres';
            $user = getenv('SUPABASE_DB_USER') ?: 'nfyvyvcakczhuqvautko';
            $pass = getenv('SUPABASE_DB_PASS') ?: 'Jothi@2025';
            $sslmode = 'require';

            $dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode={$sslmode}";

            try {
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Database connection failed']);
                exit;
            }
        }
        return self::$instance;
    }

    public static function query(string $sql, array $params = []): PDOStatement {
        $stmt = self::getInstance()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetchOne(string $sql, array $params = []): ?array {
        $result = self::query($sql, $params)->fetch();
        return $result ?: null;
    }

    public static function insert(string $table, array $data): string {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($data)));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders}) RETURNING id";
        $stmt = self::query($sql, $data);
        return $stmt->fetchColumn();
    }

    public static function update(string $table, array $data, string $where, array $whereParams = []): int {
        $sets = implode(', ', array_map(fn($c) => "{$c} = :{$c}", array_keys($data)));
        $sql = "UPDATE {$table} SET {$sets} WHERE {$where}";
        $params = array_merge($data, $whereParams);
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }
}

// JSON helpers
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function successResponse(string $message, mixed $data = null): void {
    $res = ['success' => true, 'message' => $message];
    if ($data !== null) $res['data'] = $data;
    jsonResponse($res);
}

function errorResponse(string $message, int $code = 400): void {
    jsonResponse(['success' => false, 'message' => $message], $code);
}

// Session
session_start();
