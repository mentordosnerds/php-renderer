<?php

declare(strict_types=1);

use MentorDosNerds\PhpRenderer\PhpRenderer;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/RendererInterface.php';
require_once __DIR__ . '/../src/PhpRenderer.php';

final class PhpRendererContextTest extends TestCase
{
    public function testNestedRendersRestoreTheirCallersData(): void
    {
        $renderer = new PhpRenderer(__DIR__ . '/fixtures');

        self::assertSame('parent|child|grandchild|child|parent', $renderer->render('parent', ['name' => 'parent']));
        self::assertSame('another|child|grandchild|child|another', $renderer->render('parent', ['name' => 'another']));
    }

    public function testCaughtNestedFailuresRestoreTheParentsData(): void
    {
        $renderer = new PhpRenderer(__DIR__ . '/fixtures');
        $initialLevel = ob_get_level();

        try {
            self::assertSame('parent|parent', $renderer->render('catching', [
                'name' => 'parent',
                'failure' => new RuntimeException('nested failure'),
            ]));
            self::assertSame($initialLevel, ob_get_level());
        } finally {
            while (ob_get_level() > $initialLevel) {
                ob_end_clean();
            }
        }
    }
}
