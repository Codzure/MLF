<?php
/**
 * Quick Database Schema Check
 * Verify all tables were created correctly
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/api/config/database.php';

echo "<h1>🗃️ Database Schema Verification</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .warning { color: orange; font-weight: bold; }
    .info { color: blue; }
    table { border-collapse: collapse; width: 100%; margin: 15px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    .status-good { background-color: #d4edda; }
    .status-missing { background-color: #f8d7da; }
</style>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if (!$conn) {
        echo "<div class='error'>❌ Cannot connect to database!</div>";
        exit;
    }
    
    echo "<div class='success'>✅ Connected to database successfully!</div>";
    
    // Expected tables
    $expectedTables = [
        'contact_messages' => [
            'id', 'name', 'email', 'subject', 'message', 'status', 
            'ip_address', 'user_agent', 'created_at', 'updated_at'
        ],
        'matches' => [
            'id', 'home_team', 'away_team', 'home_team_logo', 'away_team_logo',
            'match_date', 'venue', 'league', 'matchday', 'status', 'home_score', 
            'away_score', 'attendance', 'match_description', 'created_at', 'updated_at'
        ],
        'news' => [
            'id', 'title', 'slug', 'content', 'excerpt', 'featured_image', 
            'category', 'author', 'status', 'featured', 'views', 'published_at', 
            'created_at', 'updated_at'
        ],
        'leadership' => [
            'id', 'name', 'position', 'category', 'bio', 'photo_url', 'email', 
            'phone', 'order_priority', 'status', 'created_at', 'updated_at'
        ],
        'gallery' => [
            'id', 'title', 'description', 'image_url', 'category', 'event_date', 
            'photographer', 'featured', 'status', 'created_at', 'updated_at'
        ]
    ];
    
    // Check all tables
    $showTablesQuery = "SHOW TABLES";
    $stmt = $conn->prepare($showTablesQuery);
    $stmt->execute();
    $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h2>📊 Table Status Summary</h2>";
    echo "<table>";
    echo "<tr><th>Table Name</th><th>Status</th><th>Record Count</th><th>Actions</th></tr>";
    
    foreach ($expectedTables as $tableName => $expectedColumns) {
        $exists = in_array($tableName, $existingTables);
        $rowClass = $exists ? 'status-good' : 'status-missing';
        
        echo "<tr class='$rowClass'>";
        echo "<td><strong>$tableName</strong></td>";
        
        if ($exists) {
            echo "<td class='success'>✅ Exists</td>";
            
            // Count records
            try {
                $countQuery = "SELECT COUNT(*) as count FROM `$tableName`";
                $countStmt = $conn->prepare($countQuery);
                $countStmt->execute();
                $count = $countStmt->fetch()['count'];
                echo "<td>$count records</td>";
                
                if ($count > 0) {
                    echo "<td><a href='#$tableName-data' style='color: blue;'>View Data</a></td>";
                } else {
                    echo "<td><em>No data</em></td>";
                }
            } catch (Exception $e) {
                echo "<td class='error'>Error counting</td>";
                echo "<td class='error'>Check permissions</td>";
            }
        } else {
            echo "<td class='error'>❌ Missing</td>";
            echo "<td>-</td>";
            echo "<td class='error'>Import SQL schema</td>";
        }
        
        echo "</tr>";
    }
    echo "</table>";
    
    // Detailed table structure for existing tables
    foreach ($expectedTables as $tableName => $expectedColumns) {
        if (in_array($tableName, $existingTables)) {
            echo "<h3 id='$tableName-structure'>🔧 Table: $tableName</h3>";
            
            // Get table structure
            $descQuery = "DESCRIBE `$tableName`";
            $stmt = $conn->prepare($descQuery);
            $stmt->execute();
            $columns = $stmt->fetchAll();
            
            echo "<table style='font-size: 0.9em;'>";
            echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            
            foreach ($columns as $column) {
                echo "<tr>";
                echo "<td><strong>" . $column['Field'] . "</strong></td>";
                echo "<td>" . $column['Type'] . "</td>";
                echo "<td>" . $column['Null'] . "</td>";
                echo "<td>" . $column['Key'] . "</td>";
                echo "<td>" . ($column['Default'] ?? 'NULL') . "</td>";
                echo "<td>" . $column['Extra'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Check for sample data
            try {
                $sampleQuery = "SELECT COUNT(*) as count FROM `$tableName`";
                $stmt = $conn->prepare($sampleQuery);
                $stmt->execute();
                $count = $stmt->fetch()['count'];
                
                if ($count > 0) {
                    echo "<div id='$tableName-data'>";
                    echo "<h4>📋 Sample Data (Latest 5 records)</h4>";
                    
                    $dataQuery = "SELECT * FROM `$tableName` ORDER BY created_at DESC LIMIT 5";
                    $stmt = $conn->prepare($dataQuery);
                    $stmt->execute();
                    $sampleData = $stmt->fetchAll();
                    
                    if (!empty($sampleData)) {
                        echo "<table style='font-size: 0.8em;'>";
                        
                        // Header
                        echo "<tr>";
                        foreach (array_keys($sampleData[0]) as $col) {
                            echo "<th>$col</th>";
                        }
                        echo "</tr>";
                        
                        // Data
                        foreach ($sampleData as $row) {
                            echo "<tr>";
                            foreach ($row as $value) {
                                $displayValue = is_string($value) ? 
                                    (strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value) : 
                                    $value;
                                echo "<td>" . htmlspecialchars($displayValue ?? 'NULL') . "</td>";
                            }
                            echo "</tr>";
                        }
                        echo "</table>";
                    }
                    echo "</div>";
                } else {
                    echo "<div class='info'>💡 Table exists but contains no data yet.</div>";
                }
            } catch (Exception $e) {
                echo "<div class='error'>❌ Error reading sample data: " . $e->getMessage() . "</div>";
            }
            
            echo "<hr style='margin: 30px 0;'>";
        }
    }
    
    // Missing tables
    $missingTables = array_diff(array_keys($expectedTables), $existingTables);
    if (!empty($missingTables)) {
        echo "<h2 class='error'>❌ Missing Tables</h2>";
        echo "<div class='error'>The following tables are missing and need to be created:</div>";
        echo "<ul>";
        foreach ($missingTables as $table) {
            echo "<li><strong>$table</strong></li>";
        }
        echo "</ul>";
        
        echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h3>🔧 How to Fix Missing Tables:</h3>";
        echo "<ol>";
        echo "<li>Go to your Hostinger control panel</li>";
        echo "<li>Open phpMyAdmin for your database</li>";
        echo "<li>Import the <code>database_schema_hostinger.sql</code> file</li>";
        echo "<li>Refresh this page to verify</li>";
        echo "</ol>";
        echo "</div>";
    } else {
        echo "<div class='success'>✅ All required tables exist!</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
}
?>
