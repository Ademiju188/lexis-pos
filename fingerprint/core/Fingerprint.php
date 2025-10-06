<?php
namespace fingerprint;
require_once '../../private/initialize.php';

class FingerprintAuth
{
    private const HASH_COST = 12;
    private const SIMILARITY_THRESHOLD = 0.85;

    /**
     * Enroll fingerprint data by encoding the templates
     */
    public static function enroll(array $fingerprintData): array
    {
        $result = [];

        foreach ($fingerprintData as $finger => $templates) {
            if (!empty($templates[0])) {
                $result[$finger] = self::encodeFingerprint($templates[0]);
            }
        }

        return $result;
    }

    /**
     * Encode fingerprint data for storage
     */
    public static function encodeFingerprint(string $rawFingerprintData): array
    {
        return [
            'data' => base64_encode($rawFingerprintData),
            'hash' => hash('sha256', $rawFingerprintData)
        ];
    }

    /**
     * Decode stored fingerprint data
     */
    public static function decodeFingerprint(string $encodedFingerprintData): array
    {
        try {
            $fingerprintData = base64_decode($encodedFingerprintData);
            if ($fingerprintData === false) {
                throw new \Exception('Invalid base64 encoded data');
            }

            return [
                'success' => true,
                'data' => $fingerprintData
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verify a fingerprint against enrolled fingerprints
     */
    public static function verifyFingerprint(string $candidateFingerprintData): array
    {
        try {
            $enrolledFingerprints = self::getEnrolledFingerprints();

            if (empty($enrolledFingerprints)) {
                return [
                    'success' => true,
                    'verified' => false,
                    'message' => 'No enrolled fingerprints found'
                ];
            }

            $bestMatch = null;
            $bestScore = 0;

            foreach ($enrolledFingerprints as $enrolled) {
                $decoded = self::decodeFingerprint($enrolled['indexfinger']);
                $decoded2 = self::decodeFingerprint($enrolled['middlefinger']);

                if (!$decoded['success'] || $decoded2) {
                    continue;
                }

                $matchScore1 = self::compareFingerprints(
                    ['data' => $candidateFingerprintData],
                    $decoded['data']
                );

                $matchScore2 = self::compareFingerprints(
                    ['data' => $candidateFingerprintData],
                    $decoded2['data']
                );

                if ($matchScore1 > $bestScore) {
                    $bestScore = $matchScore1;
                    $bestMatch = $enrolled;
                }

                if ($matchScore2 > $bestScore) {
                    $bestScore = $matchScore2;
                    $bestMatch = $enrolled;
                }
            }

            return [
                'success' => true,
                'verified' => $bestScore >= self::SIMILARITY_THRESHOLD,
                'match_score' => $bestScore,
                'matched_fingerprint' => $bestMatch,
                'message' => $bestScore >= self::SIMILARITY_THRESHOLD 
                    ? 'Fingerprint verified' 
                    : 'No matching fingerprint found'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'verified' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Compare two fingerprint data sets
     */
    protected static function compareFingerprints($candidate, $enrolled): float
    {
        
        if (empty($candidate) || empty($enrolled)) {
            return 0.0;
        }

        // Direct hash comparison if available
        if (isset($candidate['hash'])) {
            $enrolledHash = hash('sha256', $enrolled);
            return $candidate['hash'] === $enrolledHash ? 1.0 : 0.0;
        }

        // Calculate similarity between fingerprint data
        $data1 = base64_encode($candidate['data']);
        $data2 = base64_encode($enrolled);
        
    
        // Decode if data is base64 encoded
        // $data1 = base64_decode($data1) ?: $data1;
        // $data2 = base64_decode($data2) ?: $data2;

        $len1 = strlen($data1);
        $len2 = strlen($data2);
        
        if ($len1 === 0 || $len2 === 0) {
            return 0.0;
        }

        $minLen = min($len1, $len2);
        $maxLen = max($len1, $len2);
        $matches = 0;

        // Compare byte by byte
        for ($i = 0; $i < $minLen; $i++) {
            if ($data1[$i] === $data2[$i]) {
                $matches++;
            }
        }

        // Calculate similarity score (0.0 to 1.0)
        $lengthPenalty = ($maxLen - $minLen) / $maxLen;
        $similarity = ($matches / $maxLen) * (1 - $lengthPenalty);

        return round($similarity, 2);
    }

    /**
     * Get all enrolled fingerprints from database
     */
    protected static function getEnrolledFingerprints(): array
    {
        global $db;
        $users = [];

        $sql = "SELECT id, indexfinger, middlefinger FROM users WHERE indexfinger != ''";
        $result = $db->query($sql);

        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }
}