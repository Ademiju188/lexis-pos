<?php

/**
 * DigitalPersona Device Integration for PHP
 * This example shows how to integrate with DigitalPersona devices
 * using their REST API endpoints
 */

class DigitalPersonaClient {
    private $baseUrl;
    private $apiKey;
    private $timeout;
    
    public function __construct($baseUrl = 'https://localhost:11356', $apiKey = null) {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->apiKey = $apiKey;
        $this->timeout = 30;
    }
    
    /**
     * Make HTTP request to DigitalPersona API
     */
    private function makeRequest($endpoint, $method = 'GET', $data = null) {
        $url = $this->baseUrl . $endpoint;
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => false, // For local development
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                $this->apiKey ? 'Authorization: Bearer ' . $this->apiKey : ''
            ]
        ]);
        
        if ($data && in_array($method, ['POST', 'PUT', 'PATCH'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new Exception("CURL Error: " . $error);
        }
        
        $decoded = json_decode($response, true);
        
        return [
            'status_code' => $httpCode,
            'data' => $decoded,
            'success' => $httpCode >= 200 && $httpCode < 300
        ];
    }
    
    /**
     * Get list of available devices
     */
    public function getDevices() {
        try {
            $response = $this->makeRequest('/devices');
            return $response;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    /**
     * Enroll a fingerprint
     */
    public function enrollFingerprint($userId, $deviceId = null) {
        $data = [
            'user_id' => $userId,
            'credential_type' => 'fingerprint'
        ];
        
        if ($deviceId) {
            $data['device_id'] = $deviceId;
        }
        
        try {
            $response = $this->makeRequest('/enroll', 'POST', $data);
            return $response;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    /**
     * Verify fingerprint authentication
     */
    public function verifyFingerprint($userId, $deviceId = null) {
        $data = [
            'user_id' => $userId,
            'credential_type' => 'fingerprint'
        ];
        
        if ($deviceId) {
            $data['device_id'] = $deviceId;
        }
        
        try {
            $response = $this->makeRequest('/verify', 'POST', $data);
            return $response;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    /**
     * Get device status
     */
    public function getDeviceStatus($deviceId) {
        try {
            $response = $this->makeRequest("/devices/{$deviceId}/status");
            return $response;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    /**
     * Delete user credentials
     */
    public function deleteCredentials($userId, $credentialType = 'fingerprint') {
        $data = [
            'user_id' => $userId,
            'credential_type' => $credentialType
        ];
        
        try {
            $response = $this->makeRequest('/credentials', 'DELETE', $data);
            return $response;
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
}

// Usage Examples
try {
    // Initialize the client
    $dpClient = new DigitalPersonaClient('https://localhost:11356', 'your-api-key');
    
    // Example 1: Get available devices
    echo "=== Getting Available Devices ===\n";
    $devices = $dpClient->getDevices();
    if (isset($devices['error'])) {
        echo "Error: " . $devices['error'] . "\n";
    } else {
        echo "Devices found: " . json_encode($devices['data'], JSON_PRETTY_PRINT) . "\n";
    }
    
    // Example 2: Enroll a fingerprint for user
    echo "\n=== Enrolling Fingerprint ===\n";
    $userId = 'user123';
    $enrollment = $dpClient->enrollFingerprint($userId);
    
    if (isset($enrollment['error'])) {
        echo "Enrollment Error: " . $enrollment['error'] . "\n";
    } else {
        if ($enrollment['success']) {
            echo "Fingerprint enrollment initiated for user: {$userId}\n";
            echo "Response: " . json_encode($enrollment['data'], JSON_PRETTY_PRINT) . "\n";
        } else {
            echo "Enrollment failed with status: " . $enrollment['status_code'] . "\n";
        }
    }
    
    // Example 3: Verify fingerprint
    echo "\n=== Verifying Fingerprint ===\n";
    $verification = $dpClient->verifyFingerprint($userId);
    
    if (isset($verification['error'])) {
        echo "Verification Error: " . $verification['error'] . "\n";
    } else {
        if ($verification['success']) {
            echo "Fingerprint verification successful for user: {$userId}\n";
            echo "Response: " . json_encode($verification['data'], JSON_PRETTY_PRINT) . "\n";
        } else {
            echo "Verification failed with status: " . $verification['status_code'] . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
}

/**
 * Alternative approach using WebSDK (JavaScript bridge)
 * You can create a PHP endpoint that serves HTML with DigitalPersona WebSDK
 */

function generateWebSDKPage($userId) {
    return '
<!DOCTYPE html>
<html>
<head>
    <title>DigitalPersona WebSDK Integration</title>
    <script src="https://cdn.digitalpersona.com/websdk/latest/dp.websdk.min.js"></script>
</head>
<body>
    <div id="status"></div>
    <button onclick="enrollFingerprint()">Enroll Fingerprint</button>
    <button onclick="verifyFingerprint()">Verify Fingerprint</button>
    
    <script>
        const userId = "' . htmlspecialchars($userId) . '";
        
        // Initialize DigitalPersona WebSDK
        const dpClient = new DigitalPersona.WebSDK();
        
        async function enrollFingerprint() {
            try {
                const result = await dpClient.enroll({
                    user: userId,
                    credential: DigitalPersona.Credential.Fingerprints
                });
                
                // Send result back to PHP
                fetch("/php/enrollment-result.php", {
                    method: "POST",
                    headers: {"Content-Type": "application/json"},
                    body: JSON.stringify({
                        userId: userId,
                        result: result,
                        action: "enroll"
                    })
                });
                
                document.getElementById("status").innerHTML = "Enrollment completed!";
            } catch (error) {
                document.getElementById("status").innerHTML = "Enrollment failed: " + error.message;
            }
        }
        
        async function verifyFingerprint() {
            try {
                const result = await dpClient.authenticate({
                    user: userId,
                    credential: DigitalPersona.Credential.Fingerprints
                });
                
                // Send result back to PHP
                fetch("/php/verification-result.php", {
                    method: "POST",
                    headers: {"Content-Type": "application/json"},
                    body: JSON.stringify({
                        userId: userId,
                        result: result,
                        action: "verify"
                    })
                });
                
                document.getElementById("status").innerHTML = "Verification successful!";
            } catch (error) {
                document.getElementById("status").innerHTML = "Verification failed: " + error.message;
            }
        }
    </script>
</body>
</html>';
}

// Example endpoint to serve WebSDK page
if (isset($_GET['websdk']) && isset($_GET['user'])) {
    echo generateWebSDKPage($_GET['user']);
    exit;
}

/**
 * Configuration class for easier setup
 */
class DigitalPersonaConfig {
    const DEFAULT_ENDPOINTS = [
        'devices' => '/devices',
        'enroll' => '/enroll',
        'verify' => '/verify',
        'delete' => '/credentials'
    ];
    
    const CREDENTIAL_TYPES = [
        'FINGERPRINT' => 'fingerprint',
        'FACE' => 'face',
        'PALM' => 'palm',
        'CARD' => 'card'
    ];
    
    public static function getEndpoint($type) {
        return self::DEFAULT_ENDPOINTS[$type] ?? null;
    }
}

?>