<?php

declare(strict_types=1);

use MentorDosNerds\PhpRenderer\PhpRenderer;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/RendererInterface.php';
require_once __DIR__ . '/../src/PhpRenderer.php';

final class PhpRendererBufferTest extends TestCase
{
    public function testFailedAndSuccessfulRendersPreserveTheCallersBuffer(): void
    {
        $renderer = new PhpRenderer(__DIR__ . '/fixtures');
        $failure = new RuntimeException('template failed');
        $initialLevel = ob_get_level();
        ob_start();

        try {
            echo 'before';
            self::assertSame('success', $renderer->render('success'));

            try {
                $renderer->render('failure', ['failure' => $failure]);
                self::fail('The template exception must propagate.');
            } catch (RuntimeException $caught) {
                self::assertSame($failure, $caught);
            }

            self::assertSame($initialLevel + 1, ob_get_level());
            self::assertSame('before', ob_get_contents());
            self::assertSame('success', $renderer->render('success'));
            self::assertSame('success', $renderer->render('success'));
            echo 'after';
            self::assertSame('beforeafter', ob_get_contents());
        } finally {
            while (ob_get_level() > $initialLevel) {
                ob_end_clean();
            }
        }

        self::assertSame($initialLevel, ob_get_level());
    }
}
