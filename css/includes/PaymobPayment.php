<?php
/**
 * Paymob Payment Gateway Integration
 * Handles secure payment processing through Paymob
 */
class PaymobPayment {
    private $apiKey;
    private $integrationId;
    private $iframeId;
    private $hmacSecret;
    private $apiUrl;
    
    public function __construct($config) {
        $this->apiKey = $config['api_key'];
        $this->integrationId = $config['integration_id'];
        $this->iframeId = $config['iframe_id'];
        $this->hmacSecret = $config['hmac_secret'];
        $this->apiUrl = $config['api_url'];
    }
    
    /**
     * Step 1: Get Authentication Token
     */
    public function getAuthToken() {
        $url = $this->apiUrl . '/auth/tokens';
        $data = ['api_key' => $this->apiKey];
        
        $response = $this->makeCurlRequest($url, $data);
        
        if (isset($response['token'])) {
            return $response['token'];
        }
        
        throw new Exception('Failed to get authentication token');
    }
    
    /**
     * Step 2: Create Order
     */
    public function createOrder($authToken, $amount, $merchantOrderId, $items = []) {
        $url = $this->apiUrl . '/ecommerce/orders';
        $data = [
            'auth_token' => $authToken,
            'delivery_needed' => false,
            'amount_cents' => $amount * 100, // Convert to cents
            'currency' => 'EGP',
            'merchant_order_id' => $merchantOrderId,
            'items' => $items
        ];
        
        $response = $this->makeCurlRequest($url, $data);
        
        if (isset($response['id'])) {
            return $response['id'];
        }
        
        throw new Exception('Failed to create order');
    }
    
    /**
     * Step 3: Get Payment Key
     */
    public function getPaymentKey($authToken, $orderId, $amount, $userInfo) {
        $url = $this->apiUrl . '/acceptance/payment_keys';
        $data = [
            'auth_token' => $authToken,
            'amount_cents' => $amount * 100,
            'expiration' => 3600, // 1 hour
            'order_id' => $orderId,
            'billing_data' => [
                'apartment' => 'NA',
                'email' => $userInfo['email'],
                'floor' => 'NA',
                'first_name' => $userInfo['first_name'],
                'street' => 'NA',
                'building' => 'NA',
                'phone_number' => $userInfo['phone'],
                'shipping_method' => 'NA',
                'postal_code' => 'NA',
                'city' => $userInfo['city'] ?? 'Cairo',
                'country' => 'EG',
                'last_name' => $userInfo['last_name'],
                'state' => 'Cairo'
            ],
            'currency' => 'EGP',
            'integration_id' => $this->integrationId
        ];
        
        $response = $this->makeCurlRequest($url, $data);
        
        if (isset($response['token'])) {
            return $response['token'];
        }
        
        throw new Exception('Failed to get payment key');
    }
    
    /**
     * Generate payment iframe URL
     */
    public function getPaymentUrl($paymentToken) {
        return "https://accept.paymob.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentToken}";
    }
    
    /**
     * Verify callback HMAC for security
     */
    public function verifyHmac($data) {
        if (!isset($data['hmac'])) {
            return false;
        }
        
        $concatenatedString = 
            ($data['amount_cents'] ?? '') . 
            ($data['created_at'] ?? '') . 
            ($data['currency'] ?? '') . 
            ($data['error_occured'] ?? '') . 
            ($data['has_parent_transaction'] ?? '') . 
            ($data['id'] ?? '') . 
            ($data['integration_id'] ?? '') . 
            ($data['is_3d_secure'] ?? '') . 
            ($data['is_auth'] ?? '') . 
            ($data['is_capture'] ?? '') . 
            ($data['is_refunded'] ?? '') . 
            ($data['is_standalone_payment'] ?? '') . 
            ($data['is_voided'] ?? '') . 
            ($data['order'] ?? '') . 
            ($data['owner'] ?? '') . 
            ($data['pending'] ?? '') . 
            ($data['source_data_pan'] ?? '') . 
            ($data['source_data_sub_type'] ?? '') . 
            ($data['source_data_type'] ?? '') . 
            ($data['success'] ?? '');
        
        $calculatedHmac = hash_hmac('sha512', $concatenatedString, $this->hmacSecret);
        
        return hash_equals($calculatedHmac, $data['hmac']);
    }
    
    /**
     * Make CURL request to Paymob API
     */
    private function makeCurlRequest($url, $data) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception('CURL Error: ' . $error);
        }
        
        curl_close($ch);
        
        $decoded = json_decode($response, true);
        
        if ($httpCode !== 200 && $httpCode !== 201) {
            throw new Exception('API Error: ' . ($decoded['detail'] ?? 'Unknown error'));
        }
        
        return $decoded;
    }
    
    /**
     * Format amount to cents
     */
    public function toCents($amount) {
        return intval($amount * 100);
    }
    
    /**
     * Format cents to amount
     */
    public function fromCents($cents) {
        return floatval($cents / 100);
    }
}

