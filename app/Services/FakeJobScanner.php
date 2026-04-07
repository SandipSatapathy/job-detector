<?php

namespace App\Services;

class FakeJobScanner
{
    /**
     * Comprehensive analysis of a job posting.
     */
    public function analyzePost($title, $description, $email, $url = null)
    {
        $score = 0;
        $redFlags = [];

        // 1. Email Domain Analysis
        $emailAnalysis = $this->checkEmail($email);
        $score += $emailAnalysis['score'];
        $redFlags = array_merge($redFlags, $emailAnalysis['flags']);

        // 2. Phrase & Pattern Analysis
        $contentAnalysis = $this->checkContent($description);
        $score += $contentAnalysis['score'];
        $redFlags = array_merge($redFlags, $contentAnalysis['flags']);

        // 3. Formatting & Professionalism
        $formattingAnalysis = $this->checkFormatting($description);
        $score += $formattingAnalysis['score'];
        $redFlags = array_merge($redFlags, $formattingAnalysis['flags']);

        // 4. URL Analysis
        if ($url) {
            $urlAnalysis = $this->checkUrl($url);
            $score += $urlAnalysis['score'];
            $redFlags = array_merge($redFlags, $urlAnalysis['flags']);
        }

        $finalScore = min(100, $score);

        return [
            'risk_score' => $finalScore,
            'is_fake' => $finalScore >= 45, // Lowered threshold for higher sensitivity
            'reasons' => $redFlags,
            'risk_level' => $this->getRiskLevel($finalScore)
        ];
    }

    private function checkEmail($email)
    {
        $score = 0;
        $flags = [];

        if (!$email) {
            return ['score' => 15, 'flags' => ['No contact email provided']];
        }

        $domain = strtolower(substr(strrchr($email, "@"), 1));
        
        $freeProviders = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'aol.com', 'icloud.com'];
        $disposableDomains = ['temp-mail.org', 'mailinator.com', 'guerrillamail.com'];

        if (in_array($domain, $disposableDomains)) {
            $score += 50;
            $flags[] = "Uses a disposable/temporary email domain ($domain).";
        } elseif (in_array($domain, $freeProviders)) {
            $score += 25;
            $flags[] = "Uses a public free email ($domain) instead of a corporate domain.";
        }

        return ['score' => $score, 'flags' => $flags];
    }

    private function checkContent($text)
    {
        $score = 0;
        $flags = [];
        $textLower = strtolower($text);

        $patterns = [
            'financial_scam' => [
                'phrases' => ['upfront fee', 'processing fee', 'security deposit', 'bank details required', 'buy equipment', 'reimburse you'],
                'score' => 45,
                'label' => 'Financial request detected (High Risk)'
            ],
            'low_barrier' => [
                'phrases' => ['no interview', 'immediate start', 'no experience needed', 'hiring on the spot', 'guaranteed hiring'],
                'score' => 30,
                'label' => 'Suspiciously low barrier to entry'
            ],
            'unrealistic_pay' => [
                'phrases' => ['earn thousands', 'weekly pay $', 'daily payment', 'high commission only'],
                'score' => 25,
                'label' => 'Unrealistic salary expectations'
            ],
            'sketchy_comm' => [
                'phrases' => ['whatsapp me', 'telegram only', 'contact via signal', 'dm for details'],
                'score' => 35,
                'label' => 'Uses non-professional communication channels'
            ]
        ];

        foreach ($patterns as $category => $data) {
            foreach ($data['phrases'] as $phrase) {
                if (str_contains($textLower, $phrase)) {
                    $score += $data['score'];
                    $flags[] = $data['label'] . ": '" . $phrase . "'";
                    break; // Only flag once per category
                }
            }
        }

        return ['score' => $score, 'flags' => $flags];
    }

    private function checkFormatting($text)
    {
        $score = 0;
        $flags = [];

        // Check for excessive Caps
        $uppercaseCount = preg_match_all('/[A-Z]/', $text);
        $totalChars = strlen($text);
        if ($totalChars > 0 && ($uppercaseCount / $totalChars) > 0.25) {
            $score += 15;
            $flags[] = "Excessive use of capital letters (shouting).";
        }

        // Check for excessive punctuation
        if (preg_match('/[!?]{2,}/', $text)) {
            $score += 10;
            $flags[] = "Unprofessional use of multiple exclamation/question marks.";
        }

        return ['score' => $score, 'flags' => $flags];
    }

    private function checkUrl($url)
    {
        $score = 0;
        $flags = [];

        $shorteners = ['bit.ly', 't.co', 'tinyurl.com', 'is.gd'];
        $host = parse_url($url, PHP_URL_HOST);

        foreach ($shorteners as $s) {
            if (str_contains($host, $s)) {
                $score += 20;
                $flags[] = "Uses a URL shortener which may hide the final destination.";
            }
        }

        return ['score' => $score, 'flags' => $flags];
    }

    private function getRiskLevel($score)
    {
        if ($score >= 70) return 'Critical';
        if ($score >= 45) return 'High';
        if ($score >= 20) return 'Moderate';
        return 'Low';
    }
}
