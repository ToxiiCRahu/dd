<?php
$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => 'https://chatgptfree.ai',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_SSL_VERIFYPEER => false, // Disable SSL verification
  CURLOPT_FOLLOWLOCATION => true,  // Follow redirects
  CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36' // Set user agent
]);

$response = curl_exec($curl);
$err = curl_error($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE); // Get HTTP status code

curl_close($curl);

// Initialize result array
$result = [
    'success' => false,
    'http_code' => $http_code,
    'nonce' => null,
    'error' => null
];

if ($err) {
    $result['error'] = $err;
} else {
    if ($http_code === 200) {
        // Extract the nonce value using regex
        $pattern = '/"search_nonce":"([a-f0-9]+)"/';
        preg_match($pattern, $response, $matches);
        
        if (!empty($matches[1])) {
            $result['success'] = true;
            $result['nonce'] = $matches[1];
        } else {
            $result['error'] = 'Nonce not found in response';
        }
    } else {
        $result['error'] = "HTTP request failed with code: $http_code";
    }
}

// Set header and output JSON
header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT);
?>