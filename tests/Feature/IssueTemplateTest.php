<?php

declare(strict_types=1);

/**
 * The "Suggest a project" issue form, as plain text.
 */
function suggestTemplate(): string
{
    return file_get_contents(dirname(__DIR__, 2).'/.github/ISSUE_TEMPLATE/suggest-a-project.yml');
}

it('asks for each maker on their own line, with full name and GitHub username', function () {
    $template = suggestTemplate();

    expect($template)
        ->toMatch('/- type: textarea\n    id: makers\n/')
        ->toContain('label: Who made it')
        ->toContain('One maker per line: the full name, then the GitHub username.')
        ->toContain('Jane Smith, janesmith');
});

it('checks that the project is built with PHP', function () {
    expect(suggestTemplate())
        ->toContain('- label: PHP is the main language on its server side.'."\n")
        ->not->toContain('id: list');
});

/**
 * The "Suggest a tool" issue form, as plain text.
 */
function toolTemplate(): string
{
    return file_get_contents(dirname(__DIR__, 2).'/.github/ISSUE_TEMPLATE/suggest-a-tool.yml');
}

it('has a Suggest a tool form with the candidate label', function () {
    expect(toolTemplate())
        ->toContain('name: Suggest a tool')
        ->toContain('labels: ["candidate"]')
        ->toContain('CONTRIBUTING.md#built-for-php');
});

it('asks for the same project facts as the project form', function () {
    $template = toolTemplate();

    foreach (['name', 'source', 'proof', 'makers', 'what'] as $id) {
        expect($template)->toContain("    id: {$id}\n");
    }

    expect($template)->toContain('One maker per line: the full name, then the GitHub username.');
});

it('asks which language the tool is written in, with the codes the list knows', function () {
    $template = toolTemplate();

    expect($template)
        ->toMatch('/- type: dropdown\n    id: language\n    attributes:\n      label: Main language\n/')
        ->toMatch('/id: language\n(?:.*\n)*?    validations:\n      required: true\n/');

    foreach (['Go', 'Rust', 'JavaScript', 'TypeScript', 'C', 'C++', 'Zig', 'Other'] as $language) {
        expect($template)->toContain("        - {$language}\n");
    }
});

it('checks the Built for PHP rules, with a final release', function () {
    expect(toolTemplate())
        ->toContain('- label: It shipped in the last 6 months, as a final release (not an alpha, beta or preview).')
        ->toContain('- label: "Its main purpose is PHP: it runs, builds, tests, analyses, packages or deploys PHP code."')
        ->toContain('- label: It is written mainly in a language other than PHP.');
});
