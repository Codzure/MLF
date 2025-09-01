/**
 * Comprehensive API Testing Script for Mwea LFC Foundation
 * Tests all endpoints and documents responses
 */

const API_BASE_URL = 'https://mwealegendfc.com/api';

// Test configuration
const TEST_CONFIG = {
    timeout: 10000, // 10 seconds
    verbose: true,
    logResponses: true
};

// Test results storage
let testResults = {
    total: 0,
    passed: 0,
    failed: 0,
    tests: []
};

/**
 * Utility function to log test results
 */
function logTest(testName, success, response = null, error = null) {
    testResults.total++;
    
    const result = {
        name: testName,
        success: success,
        timestamp: new Date().toISOString(),
        response: response,
        error: error
    };
    
    testResults.tests.push(result);
    
    if (success) {
        testResults.passed++;
        console.log(`✅ ${testName}`);
    } else {
        testResults.failed++;
        console.log(`❌ ${testName}`);
        if (error) console.log(`   Error: ${error}`);
    }
    
    if (TEST_CONFIG.logResponses && response) {
        console.log(`   Response:`, response);
    }
}

/**
 * Generic API test function
 */
async function testEndpoint(name, url, options = {}) {
    try {
        const response = await fetch(url, {
            timeout: TEST_CONFIG.timeout,
            ...options
        });
        
        const data = await response.json();
        
        if (response.ok && data.status === 'success') {
            logTest(name, true, data);
            return { success: true, data };
        } else {
            logTest(name, false, data, `HTTP ${response.status}: ${data.message || 'Unknown error'}`);
            return { success: false, data };
        }
    } catch (error) {
        logTest(name, false, null, error.message);
        return { success: false, error: error.message };
    }
}

/**
 * Test API Status and Health
 */
async function testApiStatus() {
    console.log('\n🔧 Testing API Status...');
    
    const result = await testEndpoint(
        'API Health Check',
        `${API_BASE_URL}/`
    );
    
    if (result.success) {
        console.log(`   Version: ${result.data.data?.version || 'Unknown'}`);
        console.log(`   Database: ${result.data.data?.database_status?.status || 'Unknown'}`);
    }
    
    return result;
}

/**
 * Test Matches API
 */
async function testMatchesAPI() {
    console.log('\n⚽ Testing Matches API...');
    
    // Test get all matches
    await testEndpoint(
        'Get All Matches',
        `${API_BASE_URL}/matches.php`
    );
    
    // Test get next match
    await testEndpoint(
        'Get Next Match',
        `${API_BASE_URL}/matches.php?next=1`
    );
    
    // Test get recent matches
    await testEndpoint(
        'Get Recent Matches',
        `${API_BASE_URL}/matches.php?recent=1&limit=3`
    );
    
    // Test get matches by status
    await testEndpoint(
        'Get Scheduled Matches',
        `${API_BASE_URL}/matches.php?status=scheduled&limit=5`
    );
    
    // Test get specific match (assuming ID 1 exists)
    await testEndpoint(
        'Get Match by ID',
        `${API_BASE_URL}/matches.php?id=1`
    );
}

/**
 * Test News API
 */
async function testNewsAPI() {
    console.log('\n📰 Testing News API...');
    
    // Test get all news
    await testEndpoint(
        'Get All News',
        `${API_BASE_URL}/news.php`
    );
    
    // Test get latest news
    await testEndpoint(
        'Get Latest News',
        `${API_BASE_URL}/news.php?latest=1&limit=5`
    );
    
    // Test get news by category
    await testEndpoint(
        'Get General News',
        `${API_BASE_URL}/news.php?category=general&limit=3`
    );
    
    // Test get featured news
    await testEndpoint(
        'Get Featured News',
        `${API_BASE_URL}/news.php?featured=1`
    );
    
    // Test get specific article (assuming ID 1 exists)
    await testEndpoint(
        'Get News by ID',
        `${API_BASE_URL}/news.php?id=1`
    );
}

/**
 * Test Leadership API
 */
async function testLeadershipAPI() {
    console.log('\n👥 Testing Leadership API...');
    
    // Test get all leadership (grouped)
    await testEndpoint(
        'Get All Leadership',
        `${API_BASE_URL}/leadership.php`
    );
    
    // Test get club leadership
    await testEndpoint(
        'Get Club Leadership',
        `${API_BASE_URL}/leadership.php?category=club_leadership`
    );
    
    // Test get executive committee
    await testEndpoint(
        'Get Executive Committee',
        `${API_BASE_URL}/leadership.php?category=executive_committee`
    );
    
    // Test get community leadership
    await testEndpoint(
        'Get Community Leadership',
        `${API_BASE_URL}/leadership.php?category=community_leadership`
    );
    
    // Test get specific member (assuming ID 1 exists)
    await testEndpoint(
        'Get Leadership Member by ID',
        `${API_BASE_URL}/leadership.php?id=1`
    );
}

/**
 * Test Gallery API
 */
async function testGalleryAPI() {
    console.log('\n📸 Testing Gallery API...');
    
    // Test get all images
    await testEndpoint(
        'Get All Gallery Images',
        `${API_BASE_URL}/gallery.php`
    );
    
    // Test get images by category
    await testEndpoint(
        'Get Match Images',
        `${API_BASE_URL}/gallery.php?category=match&limit=5`
    );
    
    // Test get training images
    await testEndpoint(
        'Get Training Images',
        `${API_BASE_URL}/gallery.php?category=training&limit=3`
    );
    
    // Test get featured images
    await testEndpoint(
        'Get Featured Images',
        `${API_BASE_URL}/gallery.php?featured=1`
    );
    
    // Test get specific image (assuming ID 1 exists)
    await testEndpoint(
        'Get Gallery Item by ID',
        `${API_BASE_URL}/gallery.php?id=1`
    );
}

/**
 * Test Contact API
 */
async function testContactAPI() {
    console.log('\n📧 Testing Contact API...');
    
    // Test contact form submission
    const contactData = {
        name: 'API Test User',
        email: 'test@example.com',
        subject: 'API Testing',
        message: 'This is an automated test message from the API testing script.'
    };
    
    const result = await testEndpoint(
        'Submit Contact Form',
        `${API_BASE_URL}/contact.php`,
        {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(contactData)
        }
    );
    
    if (result.success) {
        console.log('   📝 Test contact message submitted successfully');
    }
    
    // Test get contact messages (admin endpoint)
    await testEndpoint(
        'Get Contact Messages (Admin)',
        `${API_BASE_URL}/contact.php?limit=5`
    );
}

/**
 * Test Error Handling
 */
async function testErrorHandling() {
    console.log('\n🚫 Testing Error Handling...');
    
    // Test non-existent endpoint
    await testEndpoint(
        'Non-existent Endpoint',
        `${API_BASE_URL}/nonexistent.php`
    );
    
    // Test invalid match ID
    await testEndpoint(
        'Invalid Match ID',
        `${API_BASE_URL}/matches.php?id=99999`
    );
    
    // Test invalid news slug
    await testEndpoint(
        'Invalid News Slug',
        `${API_BASE_URL}/news.php?slug=non-existent-article`
    );
    
    // Test invalid contact form submission
    const invalidContactData = {
        name: '', // Empty required field
        email: 'invalid-email', // Invalid email
        message: '' // Empty required field
    };
    
    await testEndpoint(
        'Invalid Contact Form',
        `${API_BASE_URL}/contact.php`,
        {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(invalidContactData)
        }
    );
}

/**
 * Test Performance and Response Times
 */
async function testPerformance() {
    console.log('\n⚡ Testing Performance...');
    
    const performanceTests = [
        { name: 'API Status', url: `${API_BASE_URL}/` },
        { name: 'Next Match', url: `${API_BASE_URL}/matches.php?next=1` },
        { name: 'Latest News', url: `${API_BASE_URL}/news.php?latest=1&limit=3` },
        { name: 'Club Leadership', url: `${API_BASE_URL}/leadership.php?category=club_leadership` }
    ];
    
    for (const test of performanceTests) {
        const startTime = performance.now();
        
        try {
            const response = await fetch(test.url);
            const endTime = performance.now();
            const responseTime = Math.round(endTime - startTime);
            
            if (response.ok) {
                console.log(`   ✅ ${test.name}: ${responseTime}ms`);
                if (responseTime > 2000) {
                    console.log(`   ⚠️  Slow response time: ${responseTime}ms`);
                }
            } else {
                console.log(`   ❌ ${test.name}: Failed (${response.status})`);
            }
        } catch (error) {
            console.log(`   ❌ ${test.name}: Error - ${error.message}`);
        }
    }
}

/**
 * Generate Test Report
 */
function generateReport() {
    console.log('\n📊 TEST SUMMARY');
    console.log('=====================================');
    console.log(`Total Tests: ${testResults.total}`);
    console.log(`Passed: ${testResults.passed} ✅`);
    console.log(`Failed: ${testResults.failed} ❌`);
    console.log(`Success Rate: ${((testResults.passed / testResults.total) * 100).toFixed(1)}%`);
    
    if (testResults.failed > 0) {
        console.log('\n❌ FAILED TESTS:');
        testResults.tests
            .filter(test => !test.success)
            .forEach(test => {
                console.log(`   • ${test.name}: ${test.error || 'Unknown error'}`);
            });
    }
    
    console.log('\n🏁 Testing completed at:', new Date().toLocaleString());
    
    return testResults;
}

/**
 * Main test runner
 */
async function runAllTests() {
    console.log('🚀 Starting Mwea LFC Foundation API Tests');
    console.log(`🌐 Base URL: ${API_BASE_URL}`);
    console.log(`⏰ Started at: ${new Date().toLocaleString()}`);
    console.log('=====================================');
    
    try {
        // Run all test suites
        await testApiStatus();
        await testMatchesAPI();
        await testNewsAPI();
        await testLeadershipAPI();
        await testGalleryAPI();
        await testContactAPI();
        await testErrorHandling();
        await testPerformance();
        
        // Generate final report
        const report = generateReport();
        
        return report;
        
    } catch (error) {
        console.log('\n💥 Critical error during testing:', error);
        return { error: error.message, results: testResults };
    }
}

/**
 * Export for use in browser or Node.js
 */
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        runAllTests,
        testApiStatus,
        testMatchesAPI,
        testNewsAPI,
        testLeadershipAPI,
        testGalleryAPI,
        testContactAPI,
        testErrorHandling,
        testPerformance,
        generateReport
    };
}

// Auto-run if loaded in browser
if (typeof window !== 'undefined') {
    window.runAPITests = runAllTests;
    console.log('💡 API Testing loaded. Run runAPITests() to start testing.');
}

