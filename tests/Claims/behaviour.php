<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use MarkdownOffice\CommonMark\Directive\Directive\DirectiveSyntax;
use MarkdownOffice\Documentation\Tests\Support\Deck;
use MarkdownOffice\Documentation\Tests\Support\Document;
use MarkdownOffice\Documentation\Tests\Support\Theme;
use MarkdownOffice\Documentation\Tests\Support\Site;

/**
 * The rules the pages state about what the libraries do.
 *
 * The tables are checked against the code by `tools/check-reference.php`; what a page
 * says about a rule cannot be, because a rule is a sentence and a sentence is not a name.
 * These are the sentences, and each one is checked against the library that has to
 * behave that way.
 */

it('preserves Word prose and checks how the installed parser handles bare names in slides', function () {
    says(Site::GENERAL_DIRECTIVES, 'inline directives require brackets');
    says(Site::GENERAL_DIRECTIVES, 'Word still accepts `::toc` on its own line');

    $prose = 'Hello :D :p :name :name{bold}';
    $markdown = "# Overview\n\n{$prose}\n";

    // Word can split a sentence across runs when it writes an unclaimed directive.
    $body = Document::body("::toc\n\n" . $markdown);
    expect($body)->toContain(' TOC ')
        ->and(strip_tags($body))->toContain($prose);

    // A path install can still carry the 0.4 pin while loading newer sibling code.
    $version = InstalledVersions::getVersion('markdown-office/commonmark-generic-directives');
    if (version_compare($version, '0.5.0', '<') && preg_match(DirectiveSyntax::INLINE_PATTERN, ':D') === 1) {
        says(Site::GENERAL_DIRECTIVES, 'Presentation can reject `:D` as an unknown style');
        expect(Deck::refusal($markdown))->toContain('the text style ":D"');

        return;
    }

    expect(Deck::slide($markdown))->toContain($prose);
});

it('says that a note has to be the last thing on the slide', function () {
    says(Site::PRESENTATION_DIRECTIVES, 'a note has to be the last thing on the slide');
});

it('refuses a note that is closed but is not last, and says why', function () {
    $message = Deck::refusal("# One\n\n::note\nHello.\n::\n\n## After\n");

    expect($message)->toContain('last thing on the slide');
});

it('says that attributes are separated by a space', function () {
    says(Site::PRESENTATION_DIRECTIVES, 'Attributes are separated by a space');
});

it('says how the attributes of a shape are separated when one of them cannot be read', function () {
    $message = Deck::refusal("---\nlayout: blank\n---\n\n::rectangle{fill=red,stroke=blue}\n");

    expect($message)->toContain('separated by a space');
});

it('says that a theme is found beside the deck', function () {
    says(Site::PRESENTATION_THEMES, 'beside the deck');
    says(Site::PRESENTATION_INDEX, 'beside the deck');
});

it('finds a theme that sits beside the deck', function () {
    $message = Theme::slidesRefusal("---\ntheme: mine\n---\n\n# One\n");

    expect($message)->toBe('');
});

it('says that the two halves do opposite things with a name they do not know', function () {
    says(Site::GENERAL_DIRECTIVES, 'Markdown Word is permissive');
    says(Site::PRESENTATION_DIRECTIVES, 'it refuses it');

    // The Word half writes the name out as the author's own text.
    expect(Document::body("::somethingelse{key=value}\n"))->toContain('::somethingelse');

    // The slides half refuses it, and names it.
    expect(Deck::refusal("---\ntransition: none\n---\n\n# One\n"))
        ->toContain('names "transition"');
});

it('says that the two halves part at the look', function () {
    says(
        Site::FILES,
        'The two halves part at the look: the Word half\'s `theme.yml` may carry `styles:`, and the slides half\'s may carry `dark:`, `colors:`, `fonts:`, `style:` and `layouts:`',
    );
});

it('says that a Word theme is refused for carrying the other half\'s look', function () {
    says(
        Site::PRESENTATION_THEMES,
        'The two halves part at the look, and a Word theme that carries the slides half\'s `colors:` is refused because that is the other half\'s look',
    );
});
