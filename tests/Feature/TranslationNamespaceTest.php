<?php

declare(strict_types=1);

use AichaDigital\LaraContent\Enums\ContentType;
use AichaDigital\LaraContent\Enums\MenuItemType;
use AichaDigital\LaraContent\Enums\PublishStatus;

it('resolves the content translation namespace in the default locale', function () {
    expect(PublishStatus::DRAFT->label())->toBe('Draft')
        ->and(PublishStatus::REVIEW->label())->toBe('In review')
        ->and(PublishStatus::READY->label())->toBe('Ready to publish')
        ->and(PublishStatus::PUBLISHED->label())->toBe('Published')
        ->and(PublishStatus::ARCHIVED->label())->toBe('Archived');
});

it('resolves publish status labels per locale', function (string $locale, PublishStatus $status, string $expected) {
    app()->setLocale($locale);

    expect($status->label())->toBe($expected);
})->with([
    'en draft' => ['en', PublishStatus::DRAFT, 'Draft'],
    'en published' => ['en', PublishStatus::PUBLISHED, 'Published'],
    'es draft' => ['es', PublishStatus::DRAFT, 'Borrador'],
    'es review' => ['es', PublishStatus::REVIEW, 'En revisión'],
    'es ready' => ['es', PublishStatus::READY, 'Lista para publicar'],
    'es published' => ['es', PublishStatus::PUBLISHED, 'Publicado'],
    'es archived' => ['es', PublishStatus::ARCHIVED, 'Archivado'],
]);

it('resolves menu item type and content type labels per locale', function (string $locale, callable $label, string $expected) {
    app()->setLocale($locale);

    expect($label())->toBe($expected);
})->with([
    'en menu item page' => ['en', fn () => MenuItemType::PAGE->label(), 'Page'],
    'es menu item page' => ['es', fn () => MenuItemType::PAGE->label(), 'Página'],
    'es menu item route' => ['es', fn () => MenuItemType::ROUTE->label(), 'Ruta'],
    'es content type markdown' => ['es', fn () => ContentType::MARKDOWN->label(), 'Markdown'],
]);

it('never renders the raw translation key from a label', function () {
    foreach ([app()->getLocale(), 'es'] as $locale) {
        app()->setLocale($locale);

        foreach (PublishStatus::cases() as $status) {
            expect($status->label())
                ->not->toStartWith('content::')
                ->not->toBe($status->value);
        }
    }
});
