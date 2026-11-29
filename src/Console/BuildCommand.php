<?php

declare(strict_types=1);

namespace Simai\Docara\Console;

use Simai\Docara\Application\PageInspectionService;
use Simai\Docara\Authoring\AuthoringContract;
use Simai\Docara\Documentation\FrameworkLinkageService;
use Simai\Docara\Markdown\PreservedBlocks;
use Simai\Docara\PortableSite\BuildReceipts;
use Simai\Docara\PortableSite\PortableSiteBuilder;
use Simai\Docara\Quality\QualityReportService;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Throwable;

final class BuildCommand extends Command
{
    private string $base;

    public function __construct(private readonly PortableSiteBuilder $builder)
    {
        $this->setBase();
        parent::__construct();
    }

    public function setBase(?string $cwd = null): self
    {
        $this->base = $cwd ?: (getcwd() ?: '.');

        return $this;
    }

    protected function configure(): void
    {
        $this->setName('build')
            ->setDescription('Build the portable Docara site atomically.')
            ->addArgument('environment', InputArgument::OPTIONAL, 'Build output suffix.', 'local')
            ->addOption(
                'page',
                null,
                InputOption::VALUE_REQUIRED,
                'Rebuild one existing page by its public URL.',
            );
    }

    protected function fire(): int
    {
        $environment = (string) $this->input->getArgument('environment');
        if (preg_match('/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/D', $environment) !== 1) {
            $this->console->error('The build environment may contain only letters, digits, underscores and hyphens.');

            return self::FAILURE;
        }

        $destination = $this->base . '/build_' . $environment;
        $startedAt = microtime(true);
        try {
            $page = $this->input->getOption('page');
            $pages = $this->builder->build(
                $this->base,
                $destination,
                is_string($page) && trim($page) !== '' ? $page : null,
            );
        } catch (Throwable $exception) {
            $this->console->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->console->info(sprintf(
            'Built %d page(s) into %s in %.2fs.',
            $pages->count(),
            $destination,
            microtime(true) - $startedAt,
        ));
        try {
            // One line at most: the build never fails on a former parameter
            // name, and `docara validate page` names each use and its line.
            $deprecated = (new PageInspectionService)->parameterDeprecations($this->base);
            if ($deprecated['uses'] > 0) {
                $this->console->comment(sprintf(
                    'Deprecated component parameters: %d use(s) on %d page(s) render as before; run "docara validate page %s" for the replacements (MARKDOWN_PARAMETER_DEPRECATED).',
                    $deprecated['uses'],
                    count($deprecated['pages']),
                    $deprecated['pages'][0],
                ));
            }
        } catch (Throwable) {
            // The summary is advice; a project the scan cannot read still built.
        }
        try {
            // One line at most, like the summary above: the build is valid,
            // and `docara validate page` names each block and its line.
            $preserved = (new PageInspectionService)->preservedBlocks($this->base);
            if ($preserved['blocks'] > 0) {
                $this->console->comment(sprintf(
                    'Preserved blocks: %d block(s) on %d page(s) are kept in the source and not shown on the site; run "docara validate page %s" for their lines (%s).',
                    $preserved['blocks'],
                    count($preserved['pages']),
                    $preserved['pages'][0],
                    PreservedBlocks::CODE,
                ));
            }
        } catch (Throwable) {
            // The summary is advice; a project the scan cannot read still built.
        }
        try {
            $authoring = AuthoringContract::load($this->base)->present;
        } catch (Throwable $exception) {
            $authoring = false;
            $this->console->comment('Page authoring contract warning: ' . $exception->getMessage() . ' The build remains valid in report mode.');
        }
        if ($authoring) {
            // One line, and only for a project that opted into the
            // documentation standard. The report itself is written by
            // `docara qa report`; the build never fails on quality.
            try {
                $report = (new QualityReportService)->analyze($this->base, $destination, 0);
                $this->console->comment(sprintf(
                    'Documentation quality: %d/100, %d page(s) need attention (docara qa report%s).',
                    $report['site']['score'],
                    $report['site']['pages_needing_attention'],
                    $environment === 'local' ? '' : ' --env=' . $environment,
                ));
            } catch (Throwable $exception) {
                $this->console->comment('Documentation quality was not measured: ' . $exception->getMessage() . ' The build remains valid.');
            }
        }
        $translationReport = BuildReceipts::existing($destination) . '/translation-status.json';
        if (is_file($translationReport) && ! is_link($translationReport)) {
            $report = json_decode((string) file_get_contents($translationReport), true);
            if (is_array($report)) {
                $issues = array_sum(array_map(
                    static fn (string $status): int => (int) ($report['summary'][$status] ?? 0),
                    ['stale', 'missing', 'unverified', 'orphan', 'duplicate_key', 'structure_mismatch'],
                ));
                if ($issues > 0) {
                    $this->console->comment(($report['mode'] ?? 'report') === 'publish-current'
                        ? "Translation tracking reported $issues item(s) that need attention; publish-current mode published only current translations."
                        : "Translation tracking reported $issues item(s) that need attention; the build remains valid in report mode.");
                }
            }
        }
        $publicationReceipt = BuildReceipts::existing($destination) . '/translation-publication.json';
        if (is_file($publicationReceipt) && ! is_link($publicationReceipt)) {
            $receipt = json_decode((string) file_get_contents($publicationReceipt), true);
            if (is_array($receipt) && is_array($receipt['pages'] ?? null) && is_array($receipt['lang'] ?? null)) {
                $heldBack = count($receipt['pages']) + count($receipt['lang']);
                if ($heldBack === 0) {
                    $this->console->info('Translations: every target page and string is current; nothing was held back.');
                } else {
                    $this->console->comment(sprintf(
                        'Translations held back (mode publish-current): %d page(s) show the source text, %d page(s) withheld, %d string(s) show the source text.',
                        (int) ($receipt['summary']['source_fallback'] ?? 0),
                        (int) ($receipt['summary']['withheld'] ?? 0),
                        (int) ($receipt['summary']['source_strings'] ?? 0),
                    ));
                    foreach ($receipt['pages'] as $page) {
                        $this->console->write(sprintf(
                            '- %-16s %-12s %s [%s] %s',
                            (string) ($page['action'] ?? ''),
                            (string) ($page['status'] ?? ''),
                            (string) ($page['key'] ?? ''),
                            (string) ($page['locale'] ?? ''),
                            (string) ($page['target_path'] ?? ''),
                        ));
                    }
                    foreach ($receipt['lang'] as $string) {
                        $this->console->write(sprintf(
                            '- %-16s lang:%s [%s]',
                            (string) ($string['action'] ?? ''),
                            (string) ($string['key'] ?? ''),
                            (string) ($string['locale'] ?? ''),
                        ));
                    }
                }
            }
        }
        $documentationReport = BuildReceipts::existing($destination) . '/documentation-status.json';
        if (is_file($documentationReport) && ! is_link($documentationReport)) {
            $report = json_decode((string) file_get_contents($documentationReport), true);
            if (is_array($report)) {
                $issues = array_sum(array_map(
                    static fn (string $status): int => (int) ($report['summary'][$status] ?? 0),
                    ['new', 'changed', 'missing', 'missing_example', 'unverified', 'orphan', 'unbound'],
                ));
                if ($issues > 0) {
                    $this->console->comment("Documentation tracking reported $issues item(s) that need attention; the build remains valid in report mode.");
                }
            }
        }
        $linkageReport = BuildReceipts::existing($destination) . '/framework-linkage.json';
        if (is_file($linkageReport) && ! is_link($linkageReport)) {
            $report = json_decode((string) file_get_contents($linkageReport), true);
            if (is_array($report) && is_array($report['sources'] ?? null) && ($report['status'] ?? 'current') !== 'current') {
                $this->console->comment('Framework linkage: some pages describe units that changed; the build remains valid.');
                foreach (FrameworkLinkageService::lines($report, 10) as $line) {
                    $this->console->write($line);
                }
            }
        }

        return self::SUCCESS;
    }
}
