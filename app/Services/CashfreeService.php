<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class CashfreeService
{
    private $clientId;
    private $clientSecret;
    private $baseUrl;
    private $publicKey;

    public function __construct()
    {
        $env = config('services.cashfree.env', 'sandbox');
        
        if ($env === 'production') {
            $this->clientId = config('services.cashfree.prod_id');
            $this->clientSecret = config('services.cashfree.prod_secret');
            $this->publicKey = config('services.cashfree.prod_public_key');
            $this->baseUrl = 'https://api.cashfree.com';
        } else {
            $this->clientId = config('services.cashfree.client_id');
            $this->clientSecret = config('services.cashfree.client_secret');
            $this->publicKey = config('services.cashfree.sandbox_public_key');
            $this->baseUrl = 'https://sandbox.cashfree.com';
        }
        
        Log::info('Cashfree initialized', [
            'env' => $env,
            'base_url' => $this->baseUrl,
            'has_client_id' => !empty($this->clientId),
            'has_client_secret' => !empty($this->clientSecret)
        ]);
    }

    private function generateSignature()
    {
        $timestamp = time();
        $encodedData = $this->clientId . '.' . $timestamp;
        
        // Create temporary public key file
        $publicKeyContent = "-----BEGIN PUBLIC KEY-----\n" . 
                           chunk_split($this->publicKey, 64, "\n") . 
                           "-----END PUBLIC KEY-----";
        
        $tempFile = tempnam(sys_get_temp_dir(), 'cashfree_public_key');
        file_put_contents($tempFile, $publicKeyContent);
        
        try {
            $publicKey = openssl_pkey_get_public(file_get_contents($tempFile));
            
            if (!$publicKey) {
                throw new \Exception("Invalid Cashfree public key");
            }
            
            if (!openssl_public_encrypt($encodedData, $encrypted, $publicKey, OPENSSL_PKCS1_OAEP_PADDING)) {
                throw new \Exception("Could not encrypt data with public key");
            }
            
            $signature = base64_encode($encrypted);
            
            return [
                'signature' => $signature,
                'timestamp' => $timestamp,
            ];
        } finally {
            unlink($tempFile);
        }
    }

    public function generateAadhaarOtp($aadhaarNumber)
    {
        try {
            // Validate Aadhaar number format
            if (!preg_match('/^[0-9]{12}$/', $aadhaarNumber)) {
                return [
                    'success' => false,
                    'message' => 'Invalid Aadhaar number format. Please enter 12 digits.'
                ];
            }

            // Validate Aadhaar checksum
            if (!$this->validateAadhaarChecksum($aadhaarNumber)) {
                return [
                    'success' => false,
                    'message' => 'Invalid Aadhaar number. Please check and try again.'
                ];
            }

            $signatureData = $this->generateSignature();
            
            // Call Cashfree Aadhaar verification API
            $response = Http::timeout(30)->withHeaders([
                'x-client-secret' => $this->clientSecret,
                'x-client-id' => $this->clientId,
                'x-cf-signature' => $signatureData['signature'],
                'timestamp' => $signatureData['timestamp'],
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/verification/offline-aadhaar/otp', [
                'aadhaar_number' => $aadhaarNumber
            ]);

            $responseData = $response->json();
            $refId = $responseData['data']['ref_id'] ?? $responseData['ref_id'] ?? null;
            
            if ($response->successful() && $refId) {
                return [
                    'success' => true,
                    'message' => 'OTP sent to your registered mobile number',
                    'ref_id' => $refId
                ];
            } else {
                $errorMsg = $responseData['message'] ?? 'Failed to send OTP';
                return [
                    'success' => false,
                    'message' => $errorMsg
                ];
            }
            
        } catch (\Exception $e) {
            Log::error('Cashfree Aadhaar OTP generation exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to generate OTP. Please try again.'
            ];
        }
    }

    

    
    private function validateAadhaarChecksum($aadhaarNumber)
    {
        // Verhoeff algorithm for Aadhaar validation
        $d = [[0,1,2,3,4,5,6,7,8,9],[1,2,3,4,0,6,7,8,9,5],[2,3,4,0,1,7,8,9,5,6],[3,4,0,1,2,8,9,5,6,7],[4,0,1,2,3,9,5,6,7,8],[5,9,8,7,6,0,4,3,2,1],[6,5,9,8,7,1,0,4,3,2],[7,6,5,9,8,2,1,0,4,3],[8,7,6,5,9,3,2,1,0,4],[9,8,7,6,5,4,3,2,1,0]];
        $p = [[0,1,2,3,4,5,6,7,8,9],[1,5,7,6,2,8,3,0,9,4],[5,8,0,3,7,9,6,1,4,2],[8,9,1,6,0,4,3,5,2,7],[9,4,5,3,1,2,6,8,7,0],[4,2,8,6,5,7,3,9,0,1],[2,7,9,3,8,0,6,4,1,5],[7,0,4,6,9,1,3,2,5,8]];
        $j = [0,4,3,2,1,5,6,7,8,9];
        
        $c = 0;
        $myArray = str_split(strrev($aadhaarNumber));
        
        for($i = 0; $i < count($myArray); $i++){
            $c = $d[$c][$p[($i%8)][$myArray[$i]]];
        }
        
        return ($c == 0);
    }

    public function verifyAadhaarOtp($refId, $otp, $aadhaarNumber = null)
    {
        try {
            if (!preg_match('/^[0-9]{6}$/', $otp)) {
                return [
                    'success' => false,
                    'message' => 'Invalid OTP format. Please enter 6 digits.'
                ];
            }

            $signatureData = $this->generateSignature();
            
            $response = Http::timeout(30)->withHeaders([
                'x-client-secret' => $this->clientSecret,
                'x-client-id' => $this->clientId,
                'x-cf-signature' => $signatureData['signature'],
                'timestamp' => $signatureData['timestamp'],
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/verification/offline-aadhaar/verify', [
                'aadhaar_number' => $aadhaarNumber,
                'otp' => $otp,
                'ref_id' => $refId,
            ]);

            $responseData = $response->json();
            $data = $responseData['data'] ?? $responseData;

            if ($response->successful() && !empty($data['ref_id'])) {
                Log::info('Cashfree verification successful', ['response_data' => $data]);
                
                return [
                    'success' => true,
                    'message' => 'Aadhaar verified successfully',
                    'data' => $data  // Return the actual Cashfree data directly
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $responseData['message'] ?? 'Invalid OTP'
                ];
            }
            
        } catch (\Exception $e) {
            Log::error('Cashfree OTP verification exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Verification failed. Please try again.'
            ];
        }
    }

}