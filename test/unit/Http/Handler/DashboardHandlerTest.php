<?php

declare(strict_types=1);

namespace WebwareTest\Admin\Http\Handler;

use Laminas\Diactoros\Response\HtmlResponse;
use Laminas\Diactoros\ServerRequest;
use Mezzio\Template\TemplateRendererInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webware\Admin\Event\RegisterWidgetEvent;
use Webware\Admin\Http\Handler\DashboardHandler;

#[CoversClass(DashboardHandler::class)]
#[CoversMethod(DashboardHandler::class, 'handle')]
final class DashboardHandlerTest extends TestCase
{
    #[Test]
    public function rendersTheDashboardWithTheRegisteredWidgets(): void
    {
        $renderer = $this->createMock(TemplateRendererInterface::class);
        $renderer
            ->expects($this->once())
            ->method('render')
            ->with('admin::dashboard', ['widgets' => ['widget' => 'value']])
            ->willReturn('<html>dashboard</html>');

        $response = new DashboardHandler($renderer)->handle(
            new ServerRequest()->withAttribute(
                RegisterWidgetEvent::class,
                ['widget' => 'value'],
            ),
        );

        static::assertInstanceOf(HtmlResponse::class, $response);
        static::assertSame('<html>dashboard</html>', (string) $response->getBody());
    }
}
