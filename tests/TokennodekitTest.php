<?php
/**
 * Tests for TokenNodeKit
 */

use PHPUnit\Framework\TestCase;
use Tokennodekit\Tokennodekit;

class TokennodekitTest extends TestCase {
    private Tokennodekit $instance;

    protected function setUp(): void {
        $this->instance = new Tokennodekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennodekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
