<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\FakeJobScanner;

class FakeJobScannerTest extends TestCase
{
    public function test_detects_obvious_scam_keywords()
    {
        $scanner = new FakeJobScanner();
        $result = $scanner->analyzePost(
            'Data Entry - Urgent!', 
            'Work from home, upfront fee required, processing fee $50, bank details required immediately.', 
            'scammer@gmail.com'
        );

        $this->assertEquals('Critical', $result['risk_level']);
        $this->assertTrue($result['is_fake']);
        $this->assertGreaterThanOrEqual(70, $result['risk_score']);
        $this->assertContains("Financial request detected (High Risk): 'upfront fee'", $result['reasons']);
    }

    public function test_flags_disposable_emails()
    {
        $scanner = new FakeJobScanner();
        $result = $scanner->analyzePost(
            'Job Title', 
            'A very normal job description with no scam keywords here.', 
            'recruiter@temp-mail.org'
        );

        $this->assertEquals('High', $result['risk_level']);
        $this->assertContains("Uses a disposable/temporary email domain (temp-mail.org).", $result['reasons']);
    }

    public function test_detects_unprofessional_formatting()
    {
        $scanner = new FakeJobScanner();
        $result = $scanner->analyzePost(
            'JOB!!!!', 
            'THIS IS AN AMAZING OPPORTUNITY!!!! APPLY NOW!!!!', 
            'hr@legitcompany.com'
        );

        $this->assertContains("Excessive use of capital letters (shouting).", $result['reasons']);
        $this->assertContains("Unprofessional use of multiple exclamation/question marks.", $result['reasons']);
    }
}
