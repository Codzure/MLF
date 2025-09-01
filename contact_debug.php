<?php
/**
 * Contact Form Debug Script
 * Use this to test and diagnose contact form issues
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/api/config/database.php';
require_once __DIR__ . '/api/utils/ApiResponse.php';

echo "<h1>🔧 Contact Form Debug Tool</h1>";
echo "<style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
    .test-section { background: #f5f5f5; padding: 15px; margin: 15px 0; border-radius: 5px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .info { color: blue; }
    pre { background: #333; color: white; padding: 10px; border-radius: 3px; overflow-x: auto; }
    .btn { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 3px; cursor: pointer; margin: 5px; }
    .btn:hover { background: #005a87; }
</style>";

// Test 1: Database Connection
echo "<div class='test-section'>";
echo "<h2>📊 Test 1: Database Connection</h2>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<div class='success'>✅ Database connection successful!</div>";
        
        // Test query to check if we can access the database
        $testQuery = "SELECT 1 as test";
        $stmt = $conn->prepare($testQuery);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result && $result['test'] == 1) {
            echo "<div class='success'>✅ Database queries working!</div>";
        } else {
            echo "<div class='error'>❌ Database queries failing!</div>";
        }
        
        // Check database name
        $dbQuery = "SELECT DATABASE() as current_db";
        $stmt = $conn->prepare($dbQuery);
        $stmt->execute();
        $dbResult = $stmt->fetch();
        echo "<div class='info'>📋 Current database: " . $dbResult['current_db'] . "</div>";
        
    } else {
        echo "<div class='error'>❌ Database connection failed!</div>";
    }
} catch (Exception $e) {
    echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Test 2: Check if contact_messages table exists
echo "<div class='test-section'>";
echo "<h2>🗃️ Test 2: Contact Messages Table</h2>";

try {
    if ($conn) {
        $tableQuery = "SHOW TABLES LIKE 'contact_messages'";
        $stmt = $conn->prepare($tableQuery);
        $stmt->execute();
        $tableExists = $stmt->fetch();
        
        if ($tableExists) {
            echo "<div class='success'>✅ contact_messages table exists!</div>";
            
            // Check table structure
            $structQuery = "DESCRIBE contact_messages";
            $stmt = $conn->prepare($structQuery);
            $stmt->execute();
            $columns = $stmt->fetchAll();
            
            echo "<div class='info'>📋 Table structure:</div>";
            echo "<pre>";
            foreach ($columns as $column) {
                echo $column['Field'] . " - " . $column['Type'] . " (" . $column['Null'] . ")\n";
            }
            echo "</pre>";
            
            // Check if table has any records
            $countQuery = "SELECT COUNT(*) as total FROM contact_messages";
            $stmt = $conn->prepare($countQuery);
            $stmt->execute();
            $count = $stmt->fetch();
            echo "<div class='info'>📊 Total messages in database: " . $count['total'] . "</div>";
            
        } else {
            echo "<div class='error'>❌ contact_messages table does not exist!</div>";
            echo "<div class='info'>💡 You need to create the table using the SQL schema.</div>";
        }
    }
} catch (Exception $e) {
    echo "<div class='error'>❌ Table check error: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Test 3: Test Contact Form Submission
echo "<div class='test-section'>";
echo "<h2>📧 Test 3: Contact Form Submission</h2>";

if (isset($_POST['test_submit'])) {
    echo "<div class='info'>🧪 Testing contact form submission...</div>";
    
    try {
        // Simulate the contact form submission
        $testData = [
            'name' => $_POST['test_name'] ?? 'Test User',
            'email' => $_POST['test_email'] ?? 'test@example.com',
            'subject' => $_POST['test_subject'] ?? 'Test Subject',
            'message' => $_POST['test_message'] ?? 'This is a test message from the debug script.'
        ];
        
        // Validate required fields
        $required = ['name', 'email', 'message'];
        $errors = [];
        foreach ($required as $field) {
            if (!isset($testData[$field]) || empty(trim($testData[$field]))) {
                $errors[] = "Field '$field' is required";
            }
        }
        
        // Validate email format
        if (!filter_var($testData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }
        
        if (!empty($errors)) {
            echo "<div class='error'>❌ Validation errors:</div>";
            foreach ($errors as $error) {
                echo "<div class='error'>• $error</div>";
            }
        } else {
            // Try to insert the test data
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'debug-script';
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Debug Script';
            
            $query = "INSERT INTO contact_messages 
                     (name, email, subject, message, ip_address, user_agent, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($query);
            $result = $stmt->execute([
                trim($testData['name']),
                trim($testData['email']),
                trim($testData['subject']),
                trim($testData['message']),
                $ip,
                $userAgent,
                'new'
            ]);
            
            if ($result) {
                $messageId = $conn->lastInsertId();
                echo "<div class='success'>✅ Test message inserted successfully!</div>";
                echo "<div class='info'>📋 Message ID: $messageId</div>";
                
                // Verify the insertion
                $verifyQuery = "SELECT * FROM contact_messages WHERE id = ?";
                $stmt = $conn->prepare($verifyQuery);
                $stmt->execute([$messageId]);
                $insertedMessage = $stmt->fetch();
                
                if ($insertedMessage) {
                    echo "<div class='success'>✅ Message verified in database!</div>";
                    echo "<pre>" . json_encode($insertedMessage, JSON_PRETTY_PRINT) . "</pre>";
                } else {
                    echo "<div class='error'>❌ Message not found after insertion!</div>";
                }
            } else {
                echo "<div class='error'>❌ Failed to insert test message!</div>";
                $errorInfo = $stmt->errorInfo();
                echo "<div class='error'>SQL Error: " . $errorInfo[2] . "</div>";
            }
        }
    } catch (Exception $e) {
        echo "<div class='error'>❌ Test submission error: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<form method='POST'>";
    echo "<p>Test the contact form submission:</p>";
    echo "<input type='text' name='test_name' placeholder='Your Name' value='Debug Test User' style='width: 200px; margin: 5px; padding: 5px;'><br>";
    echo "<input type='email' name='test_email' placeholder='Your Email' value='debug@test.com' style='width: 200px; margin: 5px; padding: 5px;'><br>";
    echo "<input type='text' name='test_subject' placeholder='Subject' value='Debug Test' style='width: 200px; margin: 5px; padding: 5px;'><br>";
    echo "<textarea name='test_message' placeholder='Your Message' style='width: 300px; height: 80px; margin: 5px; padding: 5px;'>This is a test message from the debug script to verify contact form functionality.</textarea><br>";
    echo "<button type='submit' name='test_submit' class='btn'>🧪 Test Contact Form</button>";
    echo "</form>";
}
echo "</div>";

// Test 4: API Endpoint Test
echo "<div class='test-section'>";
echo "<h2>🔌 Test 4: API Endpoint</h2>";

if (isset($_POST['api_test'])) {
    echo "<div class='info'>🔍 Testing API endpoint...</div>";
    
    $apiUrl = 'https://mwealegendfc.com/api/contact.php';
    $testApiData = [
        'name' => 'API Test User',
        'email' => 'apitest@example.com',
        'subject' => 'API Endpoint Test',
        'message' => 'This is a test message sent via API to debug contact form issues.'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testApiData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($testApiData))
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        echo "<div class='error'>❌ cURL Error: $curlError</div>";
    } else {
        echo "<div class='info'>📋 HTTP Response Code: $httpCode</div>";
        echo "<div class='info'>📋 API Response:</div>";
        echo "<pre>$response</pre>";
        
        $jsonResponse = json_decode($response, true);
        if ($jsonResponse && isset($jsonResponse['status'])) {
            if ($jsonResponse['status'] === 'success') {
                echo "<div class='success'>✅ API test successful!</div>";
            } else {
                echo "<div class='error'>❌ API returned error: " . ($jsonResponse['message'] ?? 'Unknown error') . "</div>";
            }
        } else {
            echo "<div class='error'>❌ Invalid JSON response from API</div>";
        }
    }
} else {
    echo "<button onclick='document.querySelector(\"[name=api_test]\").click()' class='btn'>🔌 Test API Endpoint</button>";
    echo "<form method='POST' style='display:none;'><button type='submit' name='api_test'>Test</button></form>";
}
echo "</div>";

// Test 5: Recent Messages
echo "<div class='test-section'>";
echo "<h2>📬 Test 5: Recent Contact Messages</h2>";

try {
    if ($conn) {
        $recentQuery = "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 10";
        $stmt = $conn->prepare($recentQuery);
        $stmt->execute();
        $recentMessages = $stmt->fetchAll();
        
        if (empty($recentMessages)) {
            echo "<div class='info'>📭 No messages found in database</div>";
        } else {
            echo "<div class='success'>✅ Found " . count($recentMessages) . " recent messages:</div>";
            echo "<table border='1' cellpadding='10' style='width: 100%; border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Created</th></tr>";
            
            foreach ($recentMessages as $message) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($message['id']) . "</td>";
                echo "<td>" . htmlspecialchars($message['name']) . "</td>";
                echo "<td>" . htmlspecialchars($message['email']) . "</td>";
                echo "<td>" . htmlspecialchars($message['subject'] ?? 'No subject') . "</td>";
                echo "<td>" . htmlspecialchars($message['status']) . "</td>";
                echo "<td>" . htmlspecialchars($message['created_at']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }
} catch (Exception $e) {
    echo "<div class='error'>❌ Error fetching recent messages: " . $e->getMessage() . "</div>";
}
echo "</div>";

// Debug Information
echo "<div class='test-section'>";
echo "<h2>🐛 Debug Information</h2>";
echo "<div class='info'>📋 PHP Version: " . phpversion() . "</div>";
echo "<div class='info'>📋 Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</div>";
echo "<div class='info'>📋 Current Time: " . date('Y-m-d H:i:s') . "</div>";
echo "<div class='info'>📋 Script Path: " . __FILE__ . "</div>";
echo "<div class='info'>📋 Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "</div>";

// Check if required files exist
$requiredFiles = [
    'api/config/database.php',
    'api/utils/ApiResponse.php',
    'api/controllers/ContactController.php',
    'api/contact.php'
];

echo "<div class='info'>📂 Required Files Check:</div>";
foreach ($requiredFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        echo "<div class='success'>✅ $file exists</div>";
    } else {
        echo "<div class='error'>❌ $file missing</div>";
    }
}
echo "</div>";

echo "<div style='margin-top: 30px; padding: 20px; background: #e8f4fd; border-radius: 5px;'>";
echo "<h3>💡 Troubleshooting Guide</h3>";
echo "<ul>";
echo "<li><strong>If database connection fails:</strong> Check your Hostinger database credentials in api/config/database.php</li>";
echo "<li><strong>If table doesn't exist:</strong> Import the database_schema_hostinger.sql file via Hostinger phpMyAdmin</li>";
echo "<li><strong>If API test fails:</strong> Check file permissions and .htaccess configuration</li>";
echo "<li><strong>If messages aren't saving:</strong> Check PHP error logs in Hostinger control panel</li>";
echo "</ul>";
echo "</div>";
?>
