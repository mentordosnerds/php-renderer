<?php

declare(strict_types=1);

use MentorDosNerds\PhpRenderer\TwigRenderer;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Extra\Intl\IntlExtension;
use Twig\Loader\ArrayLoader;

require_once __DIR__ . '/../src/RendererInterface.php';
require_once __DIR__ . '/../src/TwigRenderer.php';

final class TwigRendererTest extends TestCase
{
    public function testPreservesAnExistingIntlExtension(): void
    {
        $environment = new Environment(new ArrayLoader(['hello' => 'Hello {{ name }}']));
        $extension = new IntlExtension();
        $environment->addExtension($extension);

        $renderer = new TwigRenderer($environment);

        self::assertSame($extension, $environment->getExtension(IntlExtension::class));
        self::assertSame('Hello world', $renderer->render('hello', ['name' => 'world']));
    }

    public function testAddsIntlOnceForSharedEnvironments(): void
    {
        $environment = new Environment(new ArrayLoader(['hello' => 'Hello {{ name }}']));
        $first = new TwigRenderer($environment);
        $extension = $environment->getExtension(IntlExtension::class);
        self::assertSame('Hello first', $first->render('hello', ['name' => 'first']));
        $second = new TwigRenderer($environment);

        self::assertSame($extension, $environment->getExtension(IntlExtension::class));
        self::assertSame('Hello second', $second->render('hello', ['name' => 'second']));
    }

    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testWorksWhenIntlCannotBeAutoloaded(): void
    {
        $environment = new Environment(new ArrayLoader(['hello' => 'Hello {{ name }}']));
        self::assertFalse(class_exists(IntlExtension::class, false));
        $autoloaders = spl_autoload_functions();

        foreach ($autoloaders as $autoloader) {
            spl_autoload_unregister($autoloader);
        }

        try {
            $renderer = new TwigRenderer($environment);
        } finally {
            foreach ($autoloaders as $autoloader) {
                spl_autoload_register($autoloader);
            }
        }

        self::assertFalse($environment->hasExtension(IntlExtension::class));
        self::assertSame('Hello world', $renderer->render('hello', ['name' => 'world']));
    }
}
