<?php
/**
 * Simple Contact Form Test
 * Basic test without complex dependencies
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>📧 Simple Contact Form Test</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { color: blue; }
    pre { background: #f5f5f5; padding: 10px; border-radius: 3px; }
    .btn { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; }
</style>";

// Database configuration (direct from your config)
$host = "localhost";
$db_name = "u365861277_mwea_lfc_db";
$username = "u365861277_mwea_username";
$password = "Mwealfc@2025";

echo "<h2>🔧 Step 1: Test Database Connection</h2>";

try {
    $dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    echo "<div class='success'>✅ Database connection successful!</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>❌ Database connection failed: " . $e->getMessage() . "</div>";
    echo "<div class='info'>💡 Check your database credentials in Hostinger</div>";
    exit;
}

echo "<h2>🗃️ Step 2: Check contact_messages Table</h2>";

try {
    // Check if table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
    $tableExists = $stmt->fetch();
    
    if (!$tableExists) {
        echo "<div class='error'>❌ Table 'contact_messages' does not exist!</div>";
        echo "<div class='info'>💡 Creating table now...</div>";
        
        // Create table if it doesn't exist
        $createTableSQL = "
        CREATE TABLE IF NOT EXISTS contact_messages (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(255) NOT NULL,
            email varchar(255) NOT NULL,
            subject varchar(255) DEFAULT NULL,
            message text NOT NULL,
            status enum('new','read','replied','archived') DEFAULT 'new',
            ip_address varchar(45) DEFAULT NULL,
            user_agent text DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_status (status),
            KEY idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        
        $pdo->exec($createTableSQL);
        echo "<div class='success'>✅ Table created successfully!</div>";
    } else {
        echo "<div class='success'>✅ Table 'contact_messages' exists!</div>";
    }
    
    // Check table structure
    $stmt = $pdo->query("DESCRIBE contact_messages");
    $columns = $stmt->fetchAll();
    
    echo "<div class='info'>📋 Table structure:</div>";
    echo "<pre>";
    foreach ($columns as $col) {
        echo $col['Field'] . " - " . $col['Type'] . "\n";
    }
    echo "</pre>";
    
} catch (PDOException $e) {
    echo "<div class='error'>❌ Table check failed: " . $e->getMessage() . "</div>";
}

echo "<h2>📝 Step 3: Test Message Insertion</h2>";

if (isset($_POST['test_insert'])) {
    $testName = $_POST['test_name'] ?? 'Test User';
    $testEmail = $_POST['test_email'] ?? 'test@example.com';
    $testSubject = $_POST['test_subject'] ?? 'Test Subject';
    $testMessage = $_POST['test_message'] ?? 'Test message';
    
    try {
        $insertSQL = "INSERT INTO contact_messages (name, email, subject, message, ip_address, user_agent, status) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($insertSQL);
        $result = $stmt->execute([
            $testName,
            $testEmail,
            $testSubject,
            $testMessage,
            $_SERVER['REMOTE_ADDR'] ?? 'test-ip',
            $_SERVER['HTTP_USER_AGENT'] ?? 'test-agent',
            'new'
        ]);
        
        if ($result) {
            $id = $pdo->lastInsertId();
            echo "<div class='success'>✅ Message inserted successfully! ID: $id</div>";
            
            // Verify insertion
            $verifySQL = "SELECT * FROM contact_messages WHERE id = ?";
            $stmt = $pdo->prepare($verifySQL);
            $stmt->execute([$id]);
            $inserted = $stmt->fetch();
            
            if ($inserted) {
                echo "<div class='success'>✅ Message verified in database:</div>";
                echo "<pre>" . json_encode($inserted, JSON_PRETTY_PRINT) . "</pre>";
            }
        } else {
            echo "<div class='error'>❌ Failed to insert message</div>";
        }
        
    } catch (PDOException $e) {
        echo "<div class='error'>❌ Insert failed: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<form method='POST'>";
    echo "<input type='text' name='test_name' placeholder='Name' value='Test User' style='margin: 5px; padding: 8px; width: 200px;'><br>";
    echo "<input type='email' name='test_email' placeholder='Email' value='test@example.com' style='margin: 5px; padding: 8px; width: 200px;'><br>";
    echo "<input type='text' name='test_subject' placeholder='Subject' value='Direct DB Test' style='margin: 5px; padding: 8px; width: 200px;'><br>";
    echo "<textarea name='test_message' placeholder='Message' style='margin: 5px; padding: 8px; width: 300px; height: 80px;'>This is a direct database test message.</textarea><br>";
    echo "<button type='submit' name='test_insert' class='btn'>💾 Insert Test Message</button>";
    echo "</form>";
}

echo "<h2>📬 Step 4: View All Messages</h2>";

try {
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 10");
    $messages = $stmt->fetchAll();
    
    if (empty($messages)) {
        echo "<div class='info'>📭 No messages found</div>";
    } else {
        echo "<div class='success'>✅ Found " . count($messages) . " messages:</div>";
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Created</th></tr>";
        
        foreach ($messages as $msg) {
            echo "<tr>";
            echo "<td>" . $msg['id'] . "</td>";
            echo "<td>" . htmlspecialchars($msg['name']) . "</td>";
            echo "<td>" . htmlspecialchars($msg['email']) . "</td>";
            echo "<td>" . htmlspecialchars($msg['subject'] ?? 'No subject') . "</td>";
            echo "<td>" . $msg['status'] . "</td>";
            echo "<td>" . $msg['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "<div class='error'>❌ Failed to fetch messages: " . $e->getMessage() . "</div>";
}

echo "<h2>🔍 Step 5: Test API Endpoint</h2>";

if (isset($_POST['test_api'])) {
    $apiData = [
        'name' => 'API Test User',
        'email' => 'apitest@example.com', 
        'subject' => 'API Direct Test',
        'message' => 'Testing API endpoint directly from debug script'
    ];
    
    // Test the API endpoint
    $apiUrl = 'https://mwealegendfc.com/api/contact.php';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($apiData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    echo "<div class='info'>🌐 API URL: $apiUrl</div>";
    echo "<div class='info'>📤 Request Data:</div>";
    echo "<pre>" . json_encode($apiData, JSON_PRETTY_PRINT) . "</pre>";
    
    if ($error) {
        echo "<div class='error'>❌ cURL Error: $error</div>";
    } else {
        echo "<div class='info'>📋 HTTP Code: $httpCode</div>";
        echo "<div class='info'>📥 Response:</div>";
        echo "<pre>$response</pre>";
        
        $responseData = json_decode($response, true);
        if ($responseData && isset($responseData['status'])) {
            if ($responseData['status'] === 'success') {
                echo "<div class='success'>✅ API test successful!</div>";
            } else {
                echo "<div class='error'>❌ API error: " . ($responseData['message'] ?? 'Unknown') . "</div>";
            }
        }
    }
} else {
    echo "<button onclick='this.form.submit()' class='btn'>🧪 Test API Endpoint</button>";
    echo "<form method='POST' style='display:inline;'><input type='hidden' name='test_api' value='1'></form>";
}

echo "<hr>";
echo "<div style='background: #e8f4fd; padding: 15px; border-radius: 5px;'>";
echo "<h3>🎯 Troubleshooting Summary</h3>";
echo "<ul>";
echo "<li><strong>Database Connection:</strong> " . (isset($pdo) ? "✅ Working" : "❌ Failed") . "</li>";
echo "<li><strong>Table Exists:</strong> " . (isset($tableExists) && $tableExists ? "✅ Yes" : "❌ No") . "</li>";
echo "<li><strong>Direct Insert:</strong> Test using the form above</li>";
echo "<li><strong>API Endpoint:</strong> Test using the API button above</li>";
echo "</ul>";
echo "<p><strong>Next Steps:</strong> If database works but API doesn't, check file permissions and .htaccess configuration.</p>";
echo "</div>";
?>
