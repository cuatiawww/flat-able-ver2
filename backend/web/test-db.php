<?php

// Load Yii
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';
$app = new yii\web\Application($config);

echo "<h1>Database Connection Test</h1>";
echo "<hr>";

try {
    $db = Yii::$app->db;

    echo "<h2>Connection Info:</h2>";
    echo "<ul>";
    echo "<li><strong>DSN:</strong> " . $db->dsn . "</li>";
    echo "<li><strong>Username:</strong> " . $db->username . "</li>";
    echo "<li><strong>Driver:</strong> " . $db->driverName . "</li>";
    echo "</ul>";

    // Test connection
    $db->open();
    echo "<h2 style='color: green;'>✓ Connection Successful!</h2>";

    // Get PostgreSQL version
    $version = $db->createCommand("SELECT version()")->queryScalar();
    echo "<h3>PostgreSQL Version:</h3>";
    echo "<p>" . htmlspecialchars($version) . "</p>";

    // List all tables in current database
    $tables = $db->createCommand("
        SELECT table_name
        FROM information_schema.tables
        WHERE table_schema = 'public'
        ORDER BY table_name
    ")->queryAll();

    echo "<h3>Tables in Database:</h3>";
    if (empty($tables)) {
        echo "<p><em>No tables found (database is empty)</em></p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table['table_name']) . "</li>";
        }
        echo "</ul>";
    }

    $db->close();

} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Connection Failed!</h2>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}

echo "<hr>";
echo "<p><a href='index.php'>Back to Home</a> | <a href='index.php?r=gii'>Open Gii</a></p>";
