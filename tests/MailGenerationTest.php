<?php

declare(strict_types=1);

namespace Tests;

use IgniteGen\Config\IgniteGen;
use IgniteGen\Libraries\Generator\ControllerGenerator;
use PHPUnit\Framework\TestCase;

/**
 * Covers per-table mail notification emission in generated controllers:
 * mail code appears only when enabled, the add/edit blocks follow their
 * notify flags, the emitted block guards sending with try/catch and
 * logging, a developer-modified mail block survives regeneration, and
 * every generated redirect goes through site_url().
 */
final class MailGenerationTest extends TestCase
{
    private string $tmp;

    protected function setUp(): void
    {
        $this->tmp = rtrim(sys_get_temp_dir(), '/\\')
            . DIRECTORY_SEPARATOR . 'ignitegen-mail-' . getmypid();

        if (! is_dir($this->tmp)) {
            mkdir($this->tmp . '/Controllers', 0755, true);
        }
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->tmp);
    }

    public function testDisabledMailEmitsNoMailCode(): void
    {
        $path = $this->generate(['mail' => $this->mailConfig(['enabled' => false])]);
        $code = (string) file_get_contents($path);

        $this->assertStringNotContainsString('Mailer', $code);
        $this->assertStringNotContainsString('after_add_success_mail', $code);
        $this->assertStringNotContainsString('after_edit_success_mail', $code);
        $this->assertStringContainsString('after_add_success', $code);
    }

    public function testEnabledMailEmitsMailerImportAndBothBlocks(): void
    {
        $path = $this->generate(['mail' => $this->mailConfig()]);
        $code = (string) file_get_contents($path);

        $this->assertStringContainsString('use IgniteGen\Libraries\Mail\Mailer;', $code);
        $this->assertStringContainsString('BEGIN CUSTOM:after_add_success_mail', $code);
        $this->assertStringContainsString('BEGIN CUSTOM:after_edit_success_mail', $code);
    }

    public function testGeneratedRedirectsGoThroughSiteUrl(): void
    {
        $path = $this->generate(['mail' => $this->mailConfig(['enabled' => false])]);
        $code = (string) file_get_contents($path);
        // All five controller redirects target the list route through the
        // URL helper, so they survive installs under a subfolder base URL.
        $this->assertSame(5, substr_count($code, 'redirect()->to('));
        $this->assertSame(5, preg_match_all('/redirect\(\)->to\(site_url\(/', $code));
        $this->assertStringNotContainsString("->to('fixture_items')", $code);
    }
    public function testNotifyFlagsSelectWhichBlocksAreEmitted(): void
    {
        $path = $this->generate(['mail' => $this->mailConfig(['notify_on_add' => false])]);
        $code = (string) file_get_contents($path);

        $this->assertStringNotContainsString('after_add_success_mail', $code);
        $this->assertStringContainsString('BEGIN CUSTOM:after_edit_success_mail', $code);

        $path = $this->generate(['mail' => $this->mailConfig(['notify_on_edit' => false])]);
        $code = (string) file_get_contents($path);

        $this->assertStringContainsString('BEGIN CUSTOM:after_add_success_mail', $code);
        $this->assertStringNotContainsString('after_edit_success_mail', $code);
    }

    public function testEmittedMailCodeIsValidatesRecipientsAndSurvivesFailure(): void
    {
        $path = $this->generate(['mail' => $this->mailConfig()]);
        $code = (string) file_get_contents($path);

        $this->assertStringContainsString('try {', $code);
        $this->assertStringContainsString('catch (\Throwable $mailError)', $code);
        $this->assertStringContainsString("service('log')->error(", $code);
        $this->assertStringContainsString('filter_var($recipient, FILTER_VALIDATE_EMAIL)', $code);
        $this->assertStringContainsString("env('mail.adminAddr'", $code);
        $this->assertStringContainsString("'admin@example.com'", $code);

        // Subjects are rendered from the stored template; row data stays out
        // of the body, which only names the table and the record id.
        $this->assertStringContainsString('{table}', $code);
        $this->assertStringContainsString('{id}', $code);
        $this->assertStringContainsString('$this->model->insertID()', $code);
        $this->assertStringContainsString("'Table: '", $code);
        $this->assertStringContainsString("', record ID: '", $code);
    }

    public function testMachineOwnedMailBlockFollowsSavedSettingsOnRegeneration(): void
    {
        $path = $this->generate(['mail' => $this->mailConfig()]);
        $code = (string) file_get_contents($path);

        $this->assertStringContainsString('Machine-generated mail notification', $code);
        $this->assertStringContainsString('admin@example.com', $code);

        $this->generate(['mail' => $this->mailConfig(['recipients' => 'admin, other@example.com'])]);

        $regenerated = (string) file_get_contents($path);
        $this->assertStringContainsString('other@example.com', $regenerated);
        $this->assertStringNotContainsString('admin@example.com', $regenerated);
    }

    public function testDeveloperEditedMailBlockSurvivesRegeneration(): void
    {
        $path = $this->generate(['mail' => $this->mailConfig()]);

        // Take ownership of the add block: drop the machine marker and add code.
        $code = (string) file_get_contents($path);
        $code = str_replace(
            "// Machine-generated mail notification — remove this line to take ownership of this block.\n",
            '',
            $code
        );
        $code = str_replace(
            '// BEGIN CUSTOM:after_add_success_mail',
            "// BEGIN CUSTOM:after_add_success_mail\n                \$ownerNotified = true;",
            $code
        );
        file_put_contents($path, $code);

        $this->generate(['mail' => $this->mailConfig()]);

        $regenerated = (string) file_get_contents($path);
        $this->assertStringContainsString('$ownerNotified = true;', $regenerated);
        $this->assertStringNotContainsString('Machine-generated mail notification', $regenerated);
        $this->assertSame(1, substr_count($regenerated, 'BEGIN CUSTOM:after_add_success_mail'));
        $this->assertSame(1, substr_count($regenerated, 'BEGIN CUSTOM:after_edit_success_mail'));
    }

    /**
     * @param  array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function mailConfig(array $overrides = []): array
    {
        return array_merge([
            'enabled'        => true,
            'recipients'     => 'admin, admin@example.com',
            'notify_on_add'  => true,
            'notify_on_edit' => true,
            'subject_add'    => 'Record added: {table} #{id}',
            'subject_edit'   => 'Record updated: {table} #{id}',
        ], $overrides);
    }

    /**
     * Generate the fixture controller and return its path.
     *
     * @param  array<string, mixed> $options
     */
    private function generate(array $options): string
    {
        [$path] = (new ControllerGenerator(new IgniteGen(), $this->tmp))->generate(
            'fixture_items',
            $this->schema(),
            $options
        );

        return $path;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function schema(): array
    {
        return [
            'item_id' => ['type' => 'int', 'max_length' => 11, 'nullable' => false, 'default' => null, 'primary_key' => true],
            'name'    => ['type' => 'varchar', 'max_length' => 120, 'nullable' => false, 'default' => null, 'primary_key' => false],
        ];
    }

    private function removeDirectory(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        $items = array_diff((array) scandir($path), ['.', '..']);

        foreach ($items as $item) {
            $itemPath = $path . DIRECTORY_SEPARATOR . $item;

            if (is_dir($itemPath)) {
                $this->removeDirectory($itemPath);
            } else {
                @unlink($itemPath);
            }
        }

        @rmdir($path);
    }
}
