<?php
/**
 * Tests for OauthOmelette
 */

use PHPUnit\Framework\TestCase;
use Oauthomelette\Oauthomelette;

class OauthomeletteTest extends TestCase {
    private Oauthomelette $instance;

    protected function setUp(): void {
        $this->instance = new Oauthomelette(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Oauthomelette::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
