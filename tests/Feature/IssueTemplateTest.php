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

it('asks which list the suggestion is for, and checks that it fits either list', function () {
    $template = suggestTemplate();

    expect($template)
        ->toMatch('/- type: dropdown\n    id: list\n    attributes:\n      label: Which list\?\n/')
        ->toContain('        - Built with PHP (the manifest)')
        ->toContain('        - Built for PHP (a tool written in another language)')
        ->toMatch('/id: list\n(?:.*\n)*?    validations:\n      required: true\n/')
        ->toContain('- label: PHP is the main language on its server side, or it is a tool for PHP written mainly in another language.')
        ->not->toContain('- label: PHP is the main language on its server side.'."\n");
});
