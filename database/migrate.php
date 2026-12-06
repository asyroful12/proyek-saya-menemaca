<?php
/**
 * MENEMACA - Database Migration & Management CLI Tool
 * Toko Buku Online "Temukan Makna di Setiap Halaman"
 * 
 * Usage:
 *   php database/migrate.php                  # Run schema migration
 *   php database/migrate.php --seed           # Run schema and seed realistic data
 *   php database/migrate.php --fresh          # Drop all tables, re-run schema and seed
 *   php database/migrate.php --export-mysql   # Export current SQLite data into MySQL dump
 *   php database/migrate.php --status         # Display database health & table statistics
 */

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/../app/Config/App.php';
require_once __DIR__ . '/../app/Config/Database.php';

use App\Config\Database;

$args = $argv ?? [];
$isFresh = in_array('--fresh', $args);
$isSeed = in_array('--seed', $args) || $isFresh;
$isExportMysql = in_array('--export-mysql', $args);
$isStatus = in_array('--status', $args);

echo "========================================================\n";
echo "   MENEMACA - DATABASE MIGRATION & UTILITY TOOL         \n";
echo "   Tagline: 'Temukan Makna di Setiap Halaman'           \n";
echo "========================================================\n";

$driver = Database::getDriver();
echo "Active Driver : " . strtoupper($driver) . " (" . Database::getDriverName() . ")\n";

if ($isStatus) {
    $info = Database::getDatabaseInfo();
    echo "Database Name : " . $info['database_name'] . "\n";
    echo "Location/Host : " . $info['path_or_host'] . "\n";
    echo "Database Size : " . $info['file_size_formatted'] . "\n";
    echo "Total Tables  : " . $info['tables_count'] . "\n";
    echo "Total Views   : " . $info['views_count'] . "\n";
    echo "Total Records : " . number_format($info['total_rows'], 0, ',', '.') . " rows\n\n";
    echo str_pad("TABLE NAME", 25) . str_pad("TYPE", 10) . "RECORDS\n";
    echo str_repeat("-", 45) . "\n";
    foreach ($info['table_stats'] as $st) {
        echo str_pad($st['name'], 25) . str_pad($st['type'], 10) . number_format($st['count'], 0, ',', '.') . "\n";
    }
    echo "========================================================\n";
    exit(0);
}

if ($isFresh) {
    echo "\n[!] Dropping existing tables...\n";
    if ($driver === 'sqlite') {
        $dbPath = Database::getDbPath();
        // Close PDO by unsetting or deleting file
        if (file_exists($dbPath)) {
            @unlink($dbPath);
            echo "✓ SQLite database file reset.\n";
        }
    } else {
        // MySQL drop tables
        $tables = Database::fetchAll("SHOW TABLES");
        Database::execute("SET FOREIGN_KEY_CHECKS = 0");
        foreach ($tables as $t) {
            $tblName = array_values($t)[0];
            Database::execute("DROP TABLE IF EXISTS `{$tblName}`");
        }
        Database::execute("SET FOREIGN_KEY_CHECKS = 1");
        echo "✓ MySQL tables dropped.\n";
    }
}

// 1. Run Schema
echo "\n--- 1. Executing Schema Migration ---\n";
$schemaFile = $driver === 'mysql' ? __DIR__ . '/schema_mysql.sql' : __DIR__ . '/schema.sql';
if (!file_exists($schemaFile)) {
    die("Error: Schema file not found at: {$schemaFile}\n");
}

$schemaSql = file_get_contents($schemaFile);
$db = Database::getConnection();

if ($driver === 'sqlite') {
    $db->exec($schemaSql);
} else {
    // For MySQL, split by statements
    $queries = explode(';', $schemaSql);
    foreach ($queries as $q) {
        $q = trim($q);
        if (!empty($q)) {
            $db->exec($q);
        }
    }
}
echo "✓ Schema migration executed successfully.\n";

// 2. Run Seeder if requested
if ($isSeed) {
    echo "\n--- 2. Executing Seeder ---\n";
    require __DIR__ . '/seeder.php';
    echo "✓ Database seeding completed.\n";
}

// 3. Export to MySQL Dump if requested
if ($isExportMysql || $isSeed) {
    echo "\n--- 3. Generating MySQL/phpMyAdmin Dump ---\n";
    $dumpContent = Database::generateMysqlDump();
    $dumpFile = __DIR__ . '/menemaca_mysql_dump.sql';
    file_put_contents($dumpFile, $dumpContent);
    echo "✓ Exported: " . realpath($dumpFile) . " (" . round(filesize($dumpFile) / 1024, 2) . " KB)\n";
}

echo "\n🎉 ALL DATABASE TASKS COMPLETED SUCCESSFULLY!\n";
echo "========================================================\n";
