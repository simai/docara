<?php

declare(strict_types=1);

namespace Simai\Docara\PortableSite;

use League\CommonMark\Extension\CommonMark\Node\Block\Heading;
use League\CommonMark\Extension\CommonMark\Node\Block\ListBlock;
use League\CommonMark\Extension\CommonMark\Node\Block\ListItem;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use League\CommonMark\Extension\CommonMark\Node\Inline\Emphasis;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Extension\CommonMark\Node\Inline\Link;
use League\CommonMark\Extension\CommonMark\Node\Inline\Strong;
use League\CommonMark\Extension\Strikethrough\Strikethrough;
use League\CommonMark\MarkdownConverter;
use League\CommonMark\Node\Block\Paragraph;
use League\CommonMark\Node\Inline\Newline;
use League\CommonMark\Node\Inline\Text;
use League\CommonMark\Node\Node;
use League\CommonMark\Output\RenderedContentInterface;
use League\CommonMark\Util\RegexHelper;
use League\CommonMark\Util\Xml;
use Simai\Docara\ComponentCatalog\ComponentParameterModel;
use Simai\Docara\ComponentCatalog\TypedComponentDefinitionRepository;
use Simai\Docara\ComponentCatalog\TypedRendererId;
use Simai\Docara\Declarative\Rendering\SmartRenderer;
use Simai\Docara\Declarative\Smart\SmartComponentGateway;
use Simai\Docara\Document\BlockSpace;
use Simai\Docara\Document\ComponentAliasRegistry;
use Simai\Docara\Document\ComponentBlockNode;
use Simai\Docara\Document\ContainerNode;
use Simai\Docara\Document\SourceLocation;
use Simai\Docara\Document\SourceNode;
use Simai\Docara\I18n\UiCopy;
use Simai\Docara\Markdown\AuthoringAttributeParser;
use Simai\Docara\Markdown\CommonMarkInspector;
use Simai\Docara\Markdown\DirectiveBlockStartParser;
use Simai\Docara\Markdown\DirectiveLimitExceeded;
use Simai\Docara\Markdown\DirectiveOpeningMatcher;
use Simai\Docara\Markdown\InlineComponentRenderer;
use Simai\Docara\Markdown\PreservedBlocks;
use Simai\Docara\Portable\CanonicalJson;
use Simai\Docara\Portable\PortableConfigurationException;

final class PortableMarkdownRenderer
{
    private MarkdownConverter $converter;

    private CommonMarkInspector $inspector;

    private TypedComponentDefinitionRepository $definitions;

    private PortableColumnRegionParser $columnRegions;

    private InlineComponentRenderer $inlineComponents;

    private AuthoringAttributeParser $attributes;

    private ComponentParameterModel $parameters;

    private PortableExampleRenderer $examples;

    /** @var array<string, string> */
    private array $uiCopy;

    private SmartComponentGateway $components;

    private SurfacePresentation $surfaces;

    private SmartRenderer $smartRenderer;

    private ?ProjectExampleRepository $projectExamples;

    private ExamplePreviewPolicy $examplePreviewPolicy;

    /**
     * Example ids already given on the page being rendered, per source file.
     * A page renders node by node in source order; a node at or above the
     * last line seen starts a new pass over the file, and the count restarts.
     *
     * @var array<string, array{line: int, ids: array<string, int>}>
     */
    private array $exampleIdsByFile = [];

    private CodeLinePresenter $codeLines;

    public const INTERNAL_PREVIEW_DEFAULT_TITLE = 'Example result';

    public const INTERNAL_PREVIEW_DEFAULT_TITLE_MARKER = 'data-docara-preview-default-title';

    /**
     * A diagram, math block or html frame without its own title or label
     * carries this marker with the English default; the site build swaps the
     * default for the page language (UiCopy blocks.*).
     */
    public const DEFAULT_LABEL_MARKER = 'data-docara-default-label';

    /** @var array<string, string> block => English default label */
    public const DEFAULT_LABELS = [
        'diagram' => 'Diagram',
        'math' => 'Mathematical formula',
        'html' => 'HTML example',
    ];

    public function __construct(
        ?PortableMarkdownProfile $profile = null,
        ?TypedComponentDefinitionRepository $definitions = null,
        ?SmartComponentGateway $components = null,
        ?SurfacePresentation $surfaces = null,
        ?SmartRenderer $smartRenderer = null,
        ?ProjectExampleRepository $projectExamples = null,
        ?ExamplePreviewPolicy $examplePreviewPolicy = null,
    ) {
        $profile ??= PortableMarkdownProfile::bundled();
        $this->definitions = $definitions ?? TypedComponentDefinitionRepository::bundled();
        $this->parameters = $definitions === null
            ? ComponentParameterModel::bundled()
            : ComponentParameterModel::bundled()->withTypedDefinitions($this->definitions->all());
        $this->components = $components ?? SmartComponentGateway::content();
        $this->converter = new MarkdownConverter($profile->environment());
        $this->inspector = new CommonMarkInspector(
            directiveMatcher: new DirectiveOpeningMatcher(
                $this->definitions->names(),
                $this->components->keys(),
            ),
        );
        $this->columnRegions = new PortableColumnRegionParser($this->inspector);
        $this->surfaces = $surfaces ?? new SurfacePresentation;
        $this->smartRenderer = $smartRenderer ?? new SmartRenderer;
        $this->inlineComponents = new InlineComponentRenderer(components: $this->components);
        $this->attributes = new AuthoringAttributeParser($this->parameters);
        $this->examples = new PortableExampleRenderer;
        $this->uiCopy = UiCopy::optionalDefaults('en');
        $this->projectExamples = $projectExamples;
        $this->examplePreviewPolicy = $examplePreviewPolicy ?? new ExamplePreviewPolicy;
        $this->codeLines = new CodeLinePresenter;
    }

    /**
     * @param  array<string, string>  $uiCopy
     * @param  string|null  $locale  the page language, for the words content
     *                               components say to screen readers
     */
    public function withUiCopy(array $uiCopy, ?string $locale = null): self
    {
        $renderer = clone $this;
        $renderer->uiCopy = $uiCopy + $this->uiCopy;
        $renderer->examples = new PortableExampleRenderer($renderer->uiCopy);
        if ($locale !== null) {
            $renderer->components = $this->components->withContentLocale($locale);
            $renderer->inlineComponents = new InlineComponentRenderer(components: $renderer->components);
        }

        return $renderer;
    }

    public function componentGateway(): SmartComponentGateway
    {
        return $this->components;
    }

    public function smartRenderer(): SmartRenderer
    {
        return $this->smartRenderer;
    }

    /** @return list<string> */
    public function localPublicImageDependencies(
        string $html,
        ?string $sourceRoot,
        ?string $sourceFile,
    ): array {
        preg_match_all('/<img\b(?<attributes>[^>]*)\bdata-docara-publish-local-asset(?:\s|>)/u', $html, $images);
        $assets = [];
        foreach ($images['attributes'] ?? [] as $attributes) {
            if (preg_match('/\bsrc="(?<src>[^"]+)"/u', (string) $attributes, $match) !== 1) {
                throw new PortableConfigurationException(
                    'MARKDOWN_LOCAL_IMAGE_RECEIPT_INVALID',
                    'A published local image receipt requires an admitted src.',
                );
            }
            $source = $match['src'];
            $source = html_entity_decode((string) $source, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            if (str_starts_with($source, '/assets/')) {
                $asset = $source;
            } elseif (preg_match('#^(?:\.\./)+assets/(?<path>.+)$#D', $source, $match) === 1) {
                $asset = '/assets/' . (string) $match['path'];
            } else {
                continue;
            }
            $this->localPublicImageAsset(
                $asset,
                $sourceRoot,
                $sourceFile,
                'MARKDOWN_LOCAL_IMAGE',
                'Local Markdown image',
            );
            $assets[] = $asset;
        }
        $assets = array_values(array_unique($assets));
        sort($assets, SORT_STRING);

        return $assets;
    }

    public function stripLocalPublicAssetReceipts(string $html): string
    {
        return str_replace(' data-docara-publish-local-asset', '', $html);
    }

    public function renderContainer(
        ContainerNode $node,
        string $contentHtml,
        ?string $sourceRoot = null,
        ?string $sourceFile = null,
    ): string {
        try {
            $props = $node->props;
            $space = BlockSpace::take($props, $node->alias);

            return BlockSpace::apply(match (TypedRendererId::from($node->renderer)) {
                TypedRendererId::Surface => $this->renderSurfaceContent(
                    $contentHtml,
                    $props,
                    $sourceRoot,
                    $sourceFile,
                ),
                TypedRendererId::Grid => $this->renderGridContent($contentHtml, $props),
                TypedRendererId::Card => $this->renderCardContent($contentHtml, $props),
                TypedRendererId::Tabs => $this->renderTabs($contentHtml, $props),
                default => throw new PortableConfigurationException(
                    'DOCUMENT_CONTAINER_RENDERER_UNSUPPORTED',
                    "Container renderer [{$node->renderer}] is not supported by the shared presentation runtime.",
                ),
            }, $space);
        } catch (PortableConfigurationException $exception) {
            if ($exception->hasFileLocation()) {
                throw $exception;
            }
            $location = $node->location();
            throw new PortableConfigurationException(
                $exception->errorCode,
                $exception->getMessage() . ' Source [' . $location->label() . '].',
                $exception,
                $location->file,
                '/document/container/props',
                $location->line,
                $location->column,
            );
        }
    }

    public function render(string $markdown, ?string $sourceRoot = null, ?string $sourceFile = null): string
    {
        return $this->renderAt(
            $markdown,
            $sourceRoot,
            $sourceFile,
            new SourceLocation($this->diagnosticSource($sourceRoot, $sourceFile), 1, 1, 1),
        );
    }

    public function renderAt(
        string $markdown,
        ?string $sourceRoot,
        ?string $sourceFile,
        SourceLocation $location,
        array $exampleSettings = [],
        array $codeSettings = [],
    ): string {
        if (preg_match('//u', $markdown) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_BLOCK_INPUT_INVALID',
                'Portable Markdown must be valid UTF-8.',
            );
        }
        // A :::preserved block renders nothing (PRESERVED_NOT_SHOWN).
        $markdown = PreservedBlocks::strip($markdown);
        $pass = $sourceFile ?? '';
        if (! isset($this->exampleIdsByFile[$pass]) || $location->line <= $this->exampleIdsByFile[$pass]['line']) {
            $this->exampleIdsByFile[$pass] = ['line' => $location->line, 'ids' => []];
        }
        $this->exampleIdsByFile[$pass]['line'] = $location->line;
        $this->assertRawHtmlPolicy($markdown, $this->diagnosticSource($sourceRoot, $sourceFile));

        return $this->renderCompiled($markdown, $sourceRoot, $sourceFile, $location->line, $exampleSettings, $codeSettings);
    }

    private function renderCompiled(
        string $markdown,
        ?string $sourceRoot = null,
        ?string $sourceFile = null,
        int $sourceLine = 1,
        array $exampleSettings = [],
        array $codeSettings = [],
    ): string {

        $nativeInspection = $this->inspector->inspect($markdown);
        $inline = $this->inlineComponents->extract(
            $markdown,
            $nativeInspection['literal_code_lines'],
            $this->diagnosticSource($sourceRoot, $sourceFile),
        );
        $markdown = $inline['markdown'];
        // A features card may open with an :icon[] instead of an image; the
        // card lifts that icon out of its text run (renderFeatures).
        $iconPlaceholders = array_keys(array_filter(
            $inline['replacements'],
            static fn (string $replacement): bool => str_starts_with($replacement, '<span class="docara-icon ')
                || str_starts_with($replacement, '<span class="sf-featured-icon '),
        ));
        $inspection = $this->inspectDirectives($markdown);
        $this->assertDirectivePlacement($markdown, $inspection);
        [$markdown, $blocks, $referenceMarkdown] = $this->extractBlocks($markdown, $inspection['directives']);
        $referenceDefinitions = $this->renderReferenceDefinitions(
            $this->inspector->inspect($referenceMarkdown)['references'],
        );
        if ($referenceDefinitions !== '') {
            $markdown = $referenceDefinitions . "\n\n" . $markdown;
        }
        $html = (string) $this->converter->convert($markdown);

        foreach ($blocks as $block) {
            $blockMarkdown = $block['markdown'];
            if ($referenceDefinitions !== '') {
                $blockMarkdown = $referenceDefinitions . "\n\n" . $blockMarkdown;
            }
            $renderer = TypedRendererId::from($block['renderer']);
            $space = BlockSpace::take($block['attributes'], $block['type']);
            $rendered = match ($renderer) {
                TypedRendererId::Card => $this->renderCard(
                    $this->renderCompiled($blockMarkdown, $sourceRoot, $sourceFile, $sourceLine, $exampleSettings, $codeSettings),
                    $block['attributes'],
                ),
                TypedRendererId::Columns => $this->renderColumns(
                    $block['markdown'],
                    $referenceDefinitions,
                    $block['attributes'],
                    $sourceRoot,
                    $sourceFile,
                    $sourceLine,
                    $exampleSettings,
                    $codeSettings,
                ),
                TypedRendererId::Container => $this->renderWidthContainer(
                    $block['markdown'],
                    $referenceDefinitions,
                    $block['attributes'],
                    $sourceRoot,
                    $sourceFile,
                    $sourceLine,
                    $exampleSettings,
                    $codeSettings,
                ),
                TypedRendererId::Steps => $this->renderSteps($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Cta => $this->renderCta($this->converter->convert($blockMarkdown)),
                TypedRendererId::Features => $this->renderFeatures($this->converter->convert($blockMarkdown), $iconPlaceholders),
                TypedRendererId::Hero => $this->renderHero(
                    $this->converter->convert($blockMarkdown),
                    $block['attributes'],
                    $block['markdown'],
                    $sourceRoot,
                    $sourceFile,
                    $sourceLine,
                ),
                TypedRendererId::Logos => $this->renderLogos($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Promo => $this->renderPromo($this->converter->convert($blockMarkdown)),
                TypedRendererId::Showcase => $this->renderShowcase($this->converter->convert($blockMarkdown)),
                TypedRendererId::Details => $this->renderDetails($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Download => $this->renderDownload(
                    $this->converter->convert($blockMarkdown),
                    $block['attributes'],
                ),
                TypedRendererId::Embed => $this->renderEmbed($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::InternalPreview => $this->renderInternalPreview($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Example => $this->renderExample(
                    $block['markdown'],
                    $block['attributes'],
                    $sourceRoot,
                    $sourceFile,
                    $exampleSettings,
                ),
                TypedRendererId::Figure => $this->renderFigure($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Grid => $this->renderGrid($block['markdown'], $block['attributes']),
                TypedRendererId::Media => $this->renderMedia($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Tree => $this->renderTree($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Alert => $this->renderAlert(
                    $this->converter->convert($blockMarkdown),
                    $block['attributes'],
                    $sourceFile,
                ),
                TypedRendererId::Tabs => $this->renderTabs(
                    $this->renderCompiled($block['markdown'], $sourceRoot, $sourceFile),
                    $block['attributes'],
                ),
                TypedRendererId::Banner => $this->renderBanner($this->converter->convert($blockMarkdown), $block['attributes']),
                TypedRendererId::Diagram => $this->renderDiagram($block['markdown'], $block['attributes']),
                TypedRendererId::Math => $this->renderMath($block['markdown'], $block['attributes']),
                TypedRendererId::Html => $this->renderHtml($block['markdown']),
                TypedRendererId::Code => $this->renderCode($block['attributes'], $sourceRoot, $sourceFile, $codeSettings),
                TypedRendererId::Backlinks => $this->renderBacklinks($block['attributes']),
                TypedRendererId::ComponentIndex => $this->renderComponentIndex($block['attributes']),
                TypedRendererId::AtlasIndex => $this->renderAtlasIndex($block['attributes']),
                TypedRendererId::SchemaReference => $this->renderSchemaReference($block['attributes']),
                TypedRendererId::ComponentReference => $this->renderComponentReference($block['attributes']),
                TypedRendererId::Surface => $this->renderSurface(
                    $block['markdown'],
                    $block['attributes'],
                    $sourceRoot,
                    $sourceFile,
                ),
            };
            $rendered = BlockSpace::apply($rendered, $space);
            $wrapper = '<p>' . $block['placeholder'] . '</p>';
            if (substr_count($html, $wrapper) !== 1) {
                throw new PortableConfigurationException(
                    'MARKDOWN_BLOCK_PLACEHOLDER_CARDINALITY_INVALID',
                    "Markdown block placeholder [{$block['placeholder']}] is ambiguous after rendering.",
                );
            }
            $html = str_replace($wrapper, $rendered, $html);
        }

        // A paragraph of badges alone is a row of labels, not a line of text:
        // inline badges wrapped by the text's line height touch the row above.
        // Such a paragraph wraps its badges with a gap from the Framework scale.
        $badgePlaceholders = array_keys(array_filter(
            $inline['replacements'],
            static fn (string $replacement): bool => str_starts_with($replacement, '<span class="sf-badge '),
        ));
        if ($badgePlaceholders !== []) {
            $badge = implode('|', array_map(static fn (string $placeholder): string => preg_quote($placeholder, '/'), $badgePlaceholders));
            $html = (string) preg_replace(
                '/<p>(\s*(?:' . $badge . ')(?:\s+(?:' . $badge . '))+\s*)<\/p>/u',
                '<p data-docara-badge-row class="flex flex-wrap items-cross-center gap-1/3">$1</p>',
                $html,
            );
        }

        foreach ($inline['replacements'] as $placeholder => $replacement) {
            if (substr_count($html, $placeholder) !== 1) {
                throw new PortableConfigurationException(
                    'MARKDOWN_INLINE_PLACEHOLDER_CARDINALITY_INVALID',
                    "Markdown inline placeholder [$placeholder] is ambiguous after rendering.",
                );
            }
            $html = str_replace($placeholder, $replacement, $html);
        }

        return $this->decorateNativeMarkdown($html, (bool) ($codeSettings['wrap'] ?? true));
    }

    /**
     * Extracts Docara content blocks before CommonMark runs. Smart components
     * remain the responsibility of FrameworkComponentRuntime; these blocks
     * are deliberately semantic Markdown plus SIMAI Framework utilities.
     *
     * @return array{
     *     0: string,
     *     1: list<array{type: string, renderer: string, markdown: string, placeholder: string, attributes: array<string,string>}>,
     *     2: string
     * }
     */
    private function extractBlocks(string $markdown, array $directives): array
    {
        $newline = str_contains($markdown, "\r\n") ? "\r\n" : "\n";
        $trailingNewline = str_ends_with($markdown, "\n");
        $lines = preg_split('/\r\n|\n|\r/u', $markdown);
        if (! is_array($lines)) {
            throw new PortableConfigurationException(
                'MARKDOWN_BLOCK_INPUT_INVALID',
                'Portable Markdown could not be split into lines.',
            );
        }
        if ($trailingNewline && end($lines) === '') {
            array_pop($lines);
        }

        $output = [];
        $referenceOutput = [];
        $blocks = [];

        $byStartLine = [];
        foreach ($directives as $directive) {
            $byStartLine[$directive['start_line']] = $directive;
        }

        for ($index = 0, $count = count($lines); $index < $count; $index++) {
            $lineNumber = $index + 1;
            $line = $lines[$index];
            if (! isset($byStartLine[$lineNumber])) {
                $output[] = $line;
                $referenceOutput[] = $line;

                continue;
            }

            $directive = $byStartLine[$lineNumber];
            $type = $directive['name'];
            $definition = $this->definitions->byName($type);
            $bodyMarkdown = $directive['body'];
            $startLine = $directive['start_line'];
            if ($directive['closed'] !== true) {
                throw new PortableConfigurationException(
                    'MARKDOWN_BLOCK_UNCLOSED',
                    "Markdown block [$type] at line [$startLine] is not closed.",
                );
            }
            $renderer = TypedRendererId::from((string) $definition['renderer']);
            $blockAttributes = $this->attributes->parse((string) ($directive['attributes'] ?? ''), $type);
            $allowsEmptyBody = in_array(
                $renderer,
                [TypedRendererId::Code, TypedRendererId::Backlinks, TypedRendererId::ComponentIndex, TypedRendererId::AtlasIndex, TypedRendererId::SchemaReference, TypedRendererId::ComponentReference],
                true,
            ) || ($renderer === TypedRendererId::Example && trim($blockAttributes['id'] ?? '') !== '')
                // A built page shown alone lists no file tabs.
                || ($renderer === TypedRendererId::Example
                    && array_key_exists('src', $blockAttributes)
                    && ($blockAttributes['sources'] ?? null) === 'false');
            if (trim($bodyMarkdown) === '' && ! $allowsEmptyBody) {
                throw new PortableConfigurationException(
                    'MARKDOWN_BLOCK_EMPTY',
                    "Markdown block [$type] at line [$startLine] is empty.",
                );
            }
            $bodyInspection = $this->inspectDirectives($bodyMarkdown);
            $frameworkBodyInspection = $this->inspectFrameworkDirectives($bodyMarkdown);
            $nestedPortable = $bodyInspection['directives'];
            $allowedChildCapabilities = $this->definitions->allowedChildCapabilities($type);
            // A page example's source tabs read the real files with :::code.
            $pageExample = $renderer === TypedRendererId::Example && array_key_exists('src', $blockAttributes);
            $allowsNestedPortable = $nestedPortable !== []
                && array_reduce(
                    $nestedPortable,
                    fn (bool $allowed, array $child): bool => $allowed
                        && ($pageExample
                            ? (string) $child['name'] === 'code'
                            : $this->definitions->allowsChild($type, (string) $child['name'])),
                    true,
                );
            $allowsFramework = $frameworkBodyInspection['directives'] !== []
                && $this->definitions->containerContract($type) !== null
                && array_reduce(
                    $frameworkBodyInspection['directives'],
                    fn (bool $allowed, array $child): bool => $allowed
                        && $this->supportsAnyCapability((string) $child['name'], $allowedChildCapabilities),
                    true,
                );
            if (($nestedPortable !== [] && ! $allowsNestedPortable)
                || ($frameworkBodyInspection['directives'] !== [] && ! $allowsFramework)
                || ($nestedPortable === []
                    && $frameworkBodyInspection['directives'] === []
                    && $this->inspector->containsDirectiveLikeOpening($bodyMarkdown))
            ) {
                throw new PortableConfigurationException(
                    'MARKDOWN_BLOCK_NESTING_UNSUPPORTED',
                    "Markdown block [$type] at line [$startLine] cannot contain another Docara or Smart block.",
                );
            }
            $this->assertDirectivePlacement($bodyMarkdown, $bodyInspection);

            $counter = 0;
            do {
                $placeholder = 'DOCARA_MARKDOWN_BLOCK_'
                    . strtoupper(substr(hash(
                        'sha256',
                        $type . "\0" . $startLine . "\0" . $bodyMarkdown . "\0" . $counter,
                    ), 0, 24));
                $counter++;
            } while (str_contains($markdown, $placeholder)
                || in_array($placeholder, array_column($blocks, 'placeholder'), true));
            $blocks[] = [
                'type' => $type,
                'renderer' => (string) $definition['renderer'],
                'markdown' => $bodyMarkdown,
                'placeholder' => $placeholder,
                'attributes' => $blockAttributes,
            ];
            $output[] = '';
            $output[] = $placeholder;
            $output[] = '';
            $referenceOutput[] = '';
            $bodyLines = preg_split('/\r\n|\n|\r/u', $bodyMarkdown);
            if (! is_array($bodyLines)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_BLOCK_INPUT_INVALID',
                    'Portable Markdown block body could not be split into lines.',
                );
            }
            array_push($referenceOutput, ...$bodyLines);
            $referenceOutput[] = '';
            $index = $directive['end_line'] - 1;
        }

        $result = implode($newline, $output);
        $referenceResult = implode($newline, $referenceOutput);
        if ($trailingNewline) {
            $result .= $newline;
            $referenceResult .= $newline;
        }

        return [$result, $blocks, $referenceResult];
    }

    /** @param list<string> $capabilities */
    private function supportsAnyCapability(string $smart, array $capabilities): bool
    {
        foreach ($capabilities as $capability) {
            if ($this->components->supportsCapability($smart, $capability)) {
                return true;
            }
        }

        return false;
    }

    /** @param array<string, mixed> $inspection */
    private function assertDirectivePlacement(string $markdown, array $inspection): void
    {
        $lines = preg_split('/\r\n|\n|\r/u', $markdown);
        if (! is_array($lines)) {
            throw new PortableConfigurationException(
                'MARKDOWN_BLOCK_INPUT_INVALID',
                'Portable Markdown could not be split into lines.',
            );
        }
        $recognized = array_fill_keys(array_column($inspection['directives'], 'start_line'), true);
        $ownedBodyLines = [];
        foreach ($inspection['directives'] as $directive) {
            for ($line = $directive['start_line'] + 1; $line < $directive['end_line']; $line++) {
                $ownedBodyLines[$line] = true;
            }
        }
        foreach ($lines as $index => $line) {
            $lineNumber = $index + 1;
            if (! $this->inspector->isDirectivePlacementLine($line, DirectiveBlockStartParser::PORTABLE)
                || isset($recognized[$lineNumber])
                || isset($ownedBodyLines[$lineNumber])
                || isset($inspection['code_lines'][$lineNumber])
            ) {
                continue;
            }
            if (isset($inspection['nested_lines'][$lineNumber])) {
                throw new PortableConfigurationException(
                    'MARKDOWN_BLOCK_INDENTATION_UNSUPPORTED',
                    'Docara Markdown blocks must start at the top level without indentation.',
                );
            }
        }
    }

    /** @param list<array{label: string, destination: string, title: string}> $references */
    private function renderReferenceDefinitions(array $references): string
    {
        $definitions = [];
        foreach ($references as $reference) {
            $label = $reference['label'];
            $destination = str_replace(['\\', '<', '>'], ['\\\\', '\\<', '\\>'], $reference['destination']);
            $definition = '[' . $label . ']: <' . $destination . '>';
            $title = trim(preg_replace('/\s+/u', ' ', $reference['title']) ?? $reference['title']);
            if ($title !== '') {
                $definition .= ' "' . str_replace(['\\', '"'], ['\\\\', '\\"'], $title) . '"';
            }
            $definitions[] = $definition;
        }

        return implode("\n", $definitions);
    }

    /** @param array<string,string> $attributes */
    private function renderSteps(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'steps');
        $view = $this->catalogueChoice($attributes['layout'] ?? 'timeline', 'steps', 'layout');
        // Without a named current step the list is passive: no step is marked
        // complete or current, each marker is its plain number (C101, C137).
        $current = isset($attributes['current']) ? max(1, (int) $attributes['current']) : null;
        $root = $rendered->getDocument()->firstChild();
        if (! $root instanceof ListBlock
            || $root->getListData()->type !== ListBlock::TYPE_ORDERED
            || $root->next() !== null
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_STEPS_ORDERED_LIST_REQUIRED',
                'A steps block must contain one Markdown ordered list.',
            );
        }
        $content = (string) $rendered;
        if ($view === 'timeline') {
            // The timeline is the Framework procedure (decision C194): its
            // marker numbers the step, fills a complete one and rings the
            // current one.
            $index = 0;
            $content = preg_replace_callback('/<li>(?<content>.*?)<\/li>/su', static function (array $match) use (&$index, $current): string {
                $index++;
                $state = $current === null ? null : ($index < $current ? 'complete' : ($index === $current ? 'current' : 'pending'));
                $class = match ($state) {
                    'complete' => ' sf-procedure-step--complete',
                    'current' => ' sf-procedure-step--current',
                    default => '',
                };

                // A tight list leaves a step's text without a paragraph; the
                // procedure content stacks its children, so bold or code at
                // the start of a step would stand on a line of its own. The
                // text before the first block goes into one paragraph.
                $body = (string) $match['content'];
                if (preg_match('/\A\s*<(?:p|ul|ol|div|pre|h[1-6]|section|figure|table|blockquote)\b/i', $body) !== 1) {
                    $split = preg_match('/<(?:p|ul|ol|div|pre|h[1-6]|section|figure|table|blockquote)\b/i', $body, $block, PREG_OFFSET_CAPTURE) === 1
                        ? (int) $block[0][1]
                        : strlen($body);
                    $text = trim(substr($body, 0, $split));
                    if ($text !== '') {
                        $body = '<p>' . $text . '</p>' . substr($body, $split);
                    }
                }

                return '<li' . ($state === null ? '' : ' data-step-state="' . $state . '"') . ($state === 'current' ? ' aria-current="step"' : '') . ' class="sf-procedure-step' . $class . '">'
                    . '<div class="sf-procedure-content">'
                    . $body . '</div></li>';
            }, $content) ?? $content;
            $content = preg_replace('/^<ol\b/', '<ol class="sf-procedure"', $content, 1) ?? $content;
        } else {
            $content = preg_replace('/^<ol\b/', '<ol class="flex flex-col gap-1 p-inline-start-3"', $content, 1) ?? $content;
        }

        $sectionClass = $view === 'timeline'
            ? 'm-bottom-1'
            : 'bg-surface-page border border-outline-variant radius-surface p-3 m-bottom-1';

        return '<section data-docara-block="steps" data-view="' . $view
            . '" class="' . $sectionClass . '">'
            . $content . '</section>';
    }

    /** @param array<string,string> $attributes */
    private function renderDetails(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'details');
        $open = $this->attributeBoolean($attributes['open'] ?? 'false', 'details', 'open');
        $view = $this->catalogueChoice($attributes['layout'] ?? 'outline', 'details', 'layout');
        $nodes = iterator_to_array($rendered->getDocument()->children());
        $heading = $nodes[0] ?? null;
        if (! $heading instanceof Heading || ! in_array($heading->getLevel(), [2, 3, 4], true)) {
            throw new PortableConfigurationException(
                'MARKDOWN_DETAILS_HEADING_REQUIRED',
                'A details block must start with a level-two, level-three or level-four heading.',
            );
        }
        $title = $this->inlineVisibleText($heading);
        if (! $this->containsVisibleText($title) || count($nodes) < 2) {
            throw new PortableConfigurationException(
                'MARKDOWN_DETAILS_CONTENT_REQUIRED',
                'A details block requires a visible title and content.',
            );
        }
        $content = trim((string) $rendered);
        $content = preg_replace('/^<h[2-4][^>]*>.*?<\/h[2-4]>\s*/su', '', $content, 1) ?? $content;

        // The block is the Framework accordion: the shared trigger, chevron
        // and panel, outlined by default, filled for surface and flush for
        // lines. A closed panel is hidden="until-found", so find-in-page
        // still opens it.
        $classes = 'sf-accordion' . match ($view) {
            'surface' => '',
            'lines' => ' sf-accordion--flush',
            default => ' sf-accordion--outline',
        } . ($open ? ' active' : '') . ' m-bottom-1';

        return '<article data-docara-block="details" data-view="' . $view . '" class="' . $classes . '">'
            . '<div class="sf-accordion-heading"><button class="sf-accordion-trigger" type="button" aria-expanded="' . ($open ? 'true' : 'false') . '">'
            . '<span class="sf-accordion-title flex-1 min-w-0">' . $this->escapeHtml($title) . '</span>'
            . '<i class="sf-icon" aria-hidden="true">chevron_right</i></button></div>'
            . '<div class="sf-accordion-content" role="region"' . ($open ? '' : ' hidden="until-found"') . '>' . $content . '</div></article>';
    }

    /** @param array<string,string> $attributes */
    private function renderDownload(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'download');
        $action = $this->catalogueChoice($attributes['action'] ?? 'download', 'download', 'action');
        $content = trim((string) $rendered);
        if (preg_match('/^<p><a(?<attributes>[^>]*)>(?<label>.+)<\/a><\/p>$/su', $content, $match) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_DOWNLOAD_LINK_REQUIRED',
                'A download block must contain exactly one Markdown link.',
            );
        }

        $name = trim($attributes['title'] ?? '');
        $meta = array_values(array_filter([
            trim($attributes['format'] ?? ''),
            trim($attributes['file_size'] ?? ''),
            trim($attributes['checksum'] ?? ''),
        ], static fn (string $value): bool => $value !== ''));
        $icon = $action === 'open' ? 'open_in_new' : 'download';
        $download = $action === 'download' ? ' download' : '';

        // The Framework's download-file card on the native anchor: plain classes,
        // so it needs no script. The title names the file; without one, the link text does.
        $label = $name !== '' ? $this->escapeHtml($name) : $match['label'];

        return '<a data-docara-block="download" data-action="' . $action
            . '" class="sf-download-file sf-download-file--size-2 cursor-pointer transition m-bottom-1"'
            . $match['attributes'] . $download . '>'
            . '<span class="sf-download-file__body sf-download-file-wrap">'
            . '<span class="sf-download-file__main sf-download-file-container">'
            . '<i class="sf-download-file__icon sf-icon sf-icon-loaded" aria-hidden="true">' . $icon . '</i>'
            . '<span class="sf-download-file__name sf-download-file-file-name">' . $label . '</span></span>'
            . ($meta !== [] ? '<span class="sf-download-file__size sf-download-file-file-size">' . $this->escapeHtml(implode(' · ', $meta)) . '</span>' : '')
            . '</span></a>';
    }

    /**
     * Two examples with the same source on one page would share an id: the
     * second's tabs, captions and remembered height would drive the first.
     * The second and later get -2, -3… in source order.
     */
    private function pageUniqueExampleId(string $id, ?string $sourceFile): string
    {
        $pass = $sourceFile ?? '';
        $this->exampleIdsByFile[$pass] ??= ['line' => 0, 'ids' => []];
        $count = ($this->exampleIdsByFile[$pass]['ids'][$id] ?? 0) + 1;
        $this->exampleIdsByFile[$pass]['ids'][$id] = $count;

        return $count === 1 ? $id : $id . '-' . $count;
    }

    /** @param array<string,string> $attributes */
    private function renderExample(
        string $markdown,
        array $attributes,
        ?string $sourceRoot,
        ?string $sourceFile,
        array $exampleSettings = [],
    ): string {
        $this->assertAttributes($attributes, 'example');
        $defaultLabel = ! array_key_exists('label', $attributes);
        $label = trim($attributes['label'] ?? 'Example');
        if ($label === '') {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_LABEL_INVALID',
                'An example label must contain visible text.',
            );
        }

        $exampleId = trim($attributes['id'] ?? '');
        $requestedPreview = trim($attributes['preview'] ?? 'auto');
        $fullscreen = array_key_exists('fullscreen', $attributes)
            ? $this->attributeBoolean($attributes['fullscreen'], 'example', 'fullscreen')
            : (bool) ($exampleSettings['fullscreen'] ?? true);
        $wrap = array_key_exists('wrap', $attributes)
            ? $this->attributeBoolean($attributes['wrap'], 'example', 'wrap')
            : (bool) ($exampleSettings['wrap'] ?? true);
        // sources=false shows the result alone, as on a landing page: the
        // source still builds the preview, but no tab shows it, and the
        // wrap button has no source lines to wrap.
        $showSources = ! array_key_exists('sources', $attributes)
            || $this->attributeBoolean($attributes['sources'], 'example', 'sources');
        $wrap = $wrap && $showSources;
        // layout=wide lets a showcase example leave the reading column and
        // take the page's full width, as a landing page needs.
        $wide = $this->catalogueChoice(trim($attributes['layout'] ?? 'column'), 'example', 'layout') === 'wide';
        // viewport=desktop (owner decision C111) marks an example made for a
        // desktop screen, such as a site header: it draws at 1280 in a frame
        // of its own and scrolls sideways in the column.
        // viewport=tablet does the same at the responsive viewer's tablet
        // width, 768.
        $viewport = $this->catalogueChoice(trim($attributes['viewport'] ?? 'column'), 'example', 'viewport');
        $log = $this->exampleLog($attributes);
        // theme_switch=true gives the example a theme of its own: its frame
        // starts in the page's theme and its own switch changes only itself.
        $ownTheme = $this->exampleOwnTheme($attributes);
        // scroll=true keeps the frame at its height and lets its document
        // scroll inside, as a page on a screen of that height.
        $scroll = $this->exampleScroll($attributes);
        $baseHref = null;
        $exampleAssets = [];
        if (array_key_exists('src', $attributes)) {
            return $this->renderPageExample($markdown, $attributes, $label, $defaultLabel, $fullscreen, $wrap, $sourceRoot, $sourceFile, $showSources, $wide);
        }
        if ($exampleId !== '') {
            if (trim($markdown) !== '') {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_ID_BODY_CONFLICT',
                    'An id-based example cannot contain inline fenced sources.',
                );
            }
            if (! $this->projectExamples instanceof ProjectExampleRepository) {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED',
                    'An id-based example requires a project build context.',
                );
            }
            $external = $this->projectExamples->load($exampleId, $sourceFile);
            $sources = $external['sources'];
            $baseHref = $external['base_href'];
            $exampleAssets = $external['assets'];
        } else {
            $sources = $this->exampleSources($markdown);
        }
        $hasMarkdown = isset($sources['Markdown']);
        if ($hasMarkdown && count($sources) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID',
                'A Markdown example cannot be combined with HTML, CSS or JavaScript sources.',
            );
        }
        if (! $hasMarkdown && ! isset($sources['HTML'])) {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_HTML_REQUIRED',
                'An HTML/CSS/JavaScript example must include an HTML source.',
            );
        }

        $previewDecision = $this->examplePreviewPolicy->resolve($sources, $exampleId !== '', $requestedPreview, $ownTheme, $viewport, $scroll);
        $renderId = $this->pageUniqueExampleId(
            'markdown-example-' . substr(hash('sha256', $exampleId !== '' ? $exampleId : $markdown), 0, 12),
            $sourceFile,
        );
        if ($this->projectExamples instanceof ProjectExampleRepository && is_string($sourceFile) && $sourceFile !== '') {
            $hashSources = $sources;
            ksort($hashSources, SORT_STRING);
            $this->projectExamples->recordPreview(
                $renderId,
                $sourceFile,
                $previewDecision['requested'],
                $previewDecision['resolved'],
                $previewDecision['reason'],
                hash('sha256', CanonicalJson::encode($hashSources)),
            );
        }

        $responsive = false;
        $compiledPreview = $hasMarkdown
            ? $this->renderCompiled($sources['Markdown'], $sourceRoot, $sourceFile)
            : $sources['HTML'];
        // An inline HTML example's root is the boundary between the shell and
        // the author's markup: shell prose rules stop at it, the shell cancels
        // any form submission that starts inside it, and the site builder
        // checks its ids against the whole page. Typed Markdown examples are
        // Docara's own prose and keep the plain root.
        if ($previewDecision['resolved'] !== 'inline') {
            $preview = $this->renderExampleDocument(
                $hasMarkdown ? ['HTML' => $compiledPreview] : $sources,
                $baseHref,
                $label,
                $defaultLabel,
                $log,
                $ownTheme,
                $scroll,
            );
            // A frame learns its height only once its document has drawn, so
            // an author's height holds the frame's place on a first visit;
            // the shell remembers the measured height for the next ones. A
            // scrolling frame keeps the author's height for good.
            $height = $this->exampleHeight($attributes);
            if ($height !== null) {
                $preview = preg_replace('/^<iframe /', '<iframe data-docara-example-height="' . $height . '" ', $preview, 1);
            }
        } elseif ($hasMarkdown) {
            $preview = '<div data-docara-example-inline-preview>' . $this->nestInlineHeadings($compiledPreview) . '</div>';
            // The device widths need a document of their own: the inline
            // preview reads the page's width, not the chosen one. The frame
            // stays hidden, so the shell loads it only when the reader opens
            // the responsive check.
            if ($fullscreen) {
                $responsive = true;
                $preview .= preg_replace('/^<iframe /', '<iframe data-docara-example-responsive-frame ', $this->renderExampleDocument(
                    ['HTML' => $compiledPreview],
                    $baseHref,
                    $label,
                    $defaultLabel,
                    $log,
                ), 1);
            }
        } else {
            // The page has no <base> to the example folder, as the frame
            // has, so the example's own assets/ paths point there directly.
            $inlineHtml = $baseHref === null
                ? $compiledPreview
                : (new InlineExampleAssetRebaser)->rebase($compiledPreview, $exampleAssets, $baseHref);
            $preview = '<div data-docara-example-inline-preview="html"'
                . ($exampleId === '' ? '' : ' data-docara-example-source="' . $this->escapeHtml($exampleId) . '"')
                . ' class="docara-example-inline">' . $this->nestInlineHeadings($inlineHtml) . '</div>';
            // An admitted HTML example opens in the same full-screen viewer
            // with device widths: the hidden frame holds the same sources and
            // loads only when the reader opens the viewer.
            if ($fullscreen) {
                $responsive = true;
                $preview .= preg_replace('/^<iframe /', '<iframe data-docara-example-responsive-frame ', $this->renderExampleDocument(
                    $sources,
                    $baseHref,
                    $label,
                    $defaultLabel,
                    $log,
                ), 1);
            }
        }
        $renderedSources = [];
        foreach ($sources as $language => $source) {
            $renderedSources[$language] = $this->renderCompiled(
                $this->sourceFence($source) . strtolower($language) . "\n"
                . $source . "\n" . $this->sourceFence($source) . "\n",
            );
        }

        return $this->examples->render(
            id: $renderId,
            preview: $preview,
            sources: $showSources ? $renderedSources : [],
            exampleLabel: $label,
            defaultLabel: $defaultLabel,
            copyLabel: $this->uiCopy['code.copy'],
            copiedLabel: $this->uiCopy['code.copied'],
            requestedPreview: $previewDecision['requested'],
            resolvedPreview: $previewDecision['resolved'],
            previewReason: $previewDecision['reason'],
            fullscreen: $fullscreen,
            wrap: $wrap,
            responsive: $responsive,
            wide: $wide,
            log: $log,
            viewport: $viewport,
        );
    }

    /**
     * An inline example is part of the page, so its headings would join the
     * page's own outline: a hero sample would add a second document <h1>.
     * Each heading moves one level down (h6 stays h6) and keeps its original
     * look through Framework classes: sf-h-N carries the hN family, weight and
     * margins (core.css), and "text-M heading" the hN size and line height,
     * which the Framework utilities layer otherwise sets per element (hN uses
     * --sf-text--size-M and --sf-title--height-M, M = 7 - N). A heading that
     * already names a heading or text size class keeps its own. The example's
     * Source tab still shows the markup as written; a sandboxed example is a
     * separate document and keeps its levels. Tags are read whole, so a heading
     * written inside an attribute value, a comment or a script stays text.
     */
    private function nestInlineHeadings(string $html): string
    {
        if (stripos($html, '<h') === false) {
            return $html;
        }

        return preg_replace_callback(
            '~<!--.*?-->|<(script|style)\b.*?</\1\s*>|<(?<close>/?)(?<name>[a-z][a-z0-9:-]*)(?<attributes>(?:"[^"]*"|\'[^\']*\'|[^\'">]+)*+)>~is',
            static function (array $match): string {
                if (preg_match('~\Ah[1-6]\z~i', $match['name'] ?? '') !== 1) {
                    return $match[0];
                }
                $level = (int) substr($match['name'], 1);
                $nested = min(6, $level + 1);
                if ($match['close'] === '/') {
                    return '</h' . $nested . '>';
                }
                $attributes = (string) $match['attributes'];
                if ($nested === $level || preg_match('~\sclass\s*=\s*(?:"[^"]*|\'[^\']*)\b(?:sf-h-[1-6]|text-[0-9]+)\b~i', $attributes) === 1) {
                    return '<h' . $nested . $attributes . '>';
                }
                $look = 'sf-h-' . $level . ' text-' . (7 - $level) . ' heading';
                $classed = preg_replace('~(\sclass\s*=\s*)(["\'])~i', '$1$2' . $look . ' ', $attributes, 1, $count);
                if (! is_string($classed) || $count === 0) {
                    $classed = preg_match('~\sclass\s*=~i', $attributes) === 1
                        ? $attributes
                        : ' class="' . $look . '"' . $attributes;
                }

                return '<h' . $nested . $classed . '>';
            },
            $html,
        ) ?? $html;
    }

    /** @return list<array{id:string,mode:string,requested_preview:string,resolved_preview:string,reason:string}> */
    public function examplePreviews(string $markdown, ?string $sourceRoot = null, ?string $sourceFile = null): array
    {
        $inspection = $this->inspector->inspectDirectives($markdown, DirectiveBlockStartParser::PORTABLE);
        $previews = [];
        foreach ($inspection['directives'] as $directive) {
            if (($directive['name'] ?? null) !== 'example') {
                continue;
            }
            $attributes = $this->attributes->parse((string) ($directive['attributes'] ?? ''), 'example');
            $this->assertAttributes($attributes, 'example');
            if (array_key_exists('fullscreen', $attributes)) {
                $this->attributeBoolean($attributes['fullscreen'], 'example', 'fullscreen');
            }
            if (array_key_exists('wrap', $attributes)) {
                $this->attributeBoolean($attributes['wrap'], 'example', 'wrap');
            }
            if (array_key_exists('sources', $attributes)) {
                $this->attributeBoolean($attributes['sources'], 'example', 'sources');
            }
            $this->catalogueChoice(trim($attributes['layout'] ?? 'column'), 'example', 'layout');
            $this->exampleHeight($attributes);
            $scroll = $this->exampleScroll($attributes);
            $this->exampleLog($attributes);
            $ownTheme = $this->exampleOwnTheme($attributes);
            if (trim($attributes['label'] ?? 'Example') === '') {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_LABEL_INVALID',
                    'An example label must contain visible text.',
                );
            }
            if (array_key_exists('src', $attributes)) {
                $this->pageExampleParts(
                    $attributes,
                    (string) ($directive['body'] ?? ''),
                    ! array_key_exists('sources', $attributes) || $this->attributeBoolean($attributes['sources'], 'example', 'sources'),
                );
                $previews[] = [
                    'id' => '',
                    'mode' => 'page',
                    'requested_preview' => 'page',
                    'resolved_preview' => 'page',
                    'reason' => 'built_page',
                ];

                continue;
            }
            $exampleId = trim($attributes['id'] ?? '');
            if ($exampleId !== '') {
                if (trim((string) ($directive['body'] ?? '')) !== '') {
                    throw new PortableConfigurationException(
                        'MARKDOWN_EXAMPLE_ID_BODY_CONFLICT',
                        'An id-based example cannot contain inline fenced sources.',
                    );
                }
                if (! $this->projectExamples instanceof ProjectExampleRepository) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_EXAMPLE_PROJECT_CONTEXT_REQUIRED',
                        'An id-based example requires a project build context.',
                    );
                }
                $sources = $this->projectExamples->load($exampleId, $sourceFile)['sources'];
            } else {
                $sources = $this->exampleSources((string) ($directive['body'] ?? ''));
            }
            $hasMarkdown = isset($sources['Markdown']);
            if ($hasMarkdown && count($sources) !== 1) {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_SOURCE_COMBINATION_INVALID',
                    'A Markdown example cannot be combined with HTML, CSS or JavaScript sources.',
                );
            }
            if (! $hasMarkdown && ! isset($sources['HTML'])) {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_HTML_REQUIRED',
                    'An HTML/CSS/JavaScript example must include an HTML source.',
                );
            }
            $decision = $this->examplePreviewPolicy->resolve(
                $sources,
                $exampleId !== '',
                trim($attributes['preview'] ?? 'auto'),
                $ownTheme,
                $this->catalogueChoice(trim($attributes['viewport'] ?? 'column'), 'example', 'viewport'),
                $scroll,
            );
            $previews[] = [
                'id' => $exampleId,
                'mode' => $exampleId === '' ? 'inline' : 'reusable',
                'requested_preview' => $decision['requested'],
                'resolved_preview' => $decision['resolved'],
                'reason' => $decision['reason'],
            ];
        }

        return $previews;
    }

    /**
     * A page example shows a whole built page of the site in the example frame
     * and the files that make it on the source tabs. Its body is a list of
     * sections: a third-level heading names a tab and the Markdown under it,
     * usually a :::code block that reads the real file, becomes the tab.
     *
     * @param  array<string,string>  $attributes
     */
    private function renderPageExample(
        string $markdown,
        array $attributes,
        string $label,
        bool $defaultLabel,
        bool $fullscreen,
        bool $wrap,
        ?string $sourceRoot,
        ?string $sourceFile,
        bool $showSources = true,
        bool $wide = false,
    ): string {
        ['src' => $src, 'sections' => $sections] = $this->pageExampleParts($attributes, $markdown, $showSources);
        $sources = [];
        foreach ($showSources ? $sections : [] as $title => $body) {
            $sources[$title] = $this->renderCompiled($body, $sourceRoot, $sourceFile);
        }
        // The page is a document of the same site: it needs no sandbox, keeps
        // its own height and follows the reader's theme from the site's
        // storage. The responsive viewer still sets the frame's real width.
        $preview = '<iframe src="' . $this->escapeHtml($src) . '" title="' . $this->escapeHtml($label) . '"'
            . ($defaultLabel ? ' data-docara-example-default-label' : '')
            . ' data-docara-example-frame data-docara-example-page data-sf-observer="ignore"'
            . ' class="w-full border-0 bg-surface-page" allow="clipboard-write" loading="lazy"></iframe>';
        $renderId = $this->pageUniqueExampleId(
            'markdown-example-' . substr(hash('sha256', $src . "\n" . $markdown), 0, 12),
            $sourceFile,
        );

        return $this->examples->render(
            id: $renderId,
            preview: $preview,
            sources: $sources,
            exampleLabel: $label,
            defaultLabel: $defaultLabel,
            copyLabel: $this->uiCopy['code.copy'],
            copiedLabel: $this->uiCopy['code.copied'],
            requestedPreview: 'page',
            resolvedPreview: 'page',
            previewReason: 'built_page',
            fullscreen: $fullscreen,
            wrap: $wrap,
            responsive: true,
            wide: $wide,
        );
    }

    /**
     * @param  array<string,string>  $attributes
     * @return array{src:string,sections:array<string,string>}
     */
    private function pageExampleParts(array $attributes, string $markdown, bool $showSources = true): array
    {
        // The log listens inside the example's own document; a page example
        // shows a whole built page, which keeps its own console and events,
        // and follows the reader's theme from the site's storage. It already
        // draws a desktop screen, so viewport has nothing to change.
        foreach (['id', 'preview', 'log', 'log_console', 'log_open', 'theme_switch', 'viewport', 'scroll'] as $conflict) {
            if (array_key_exists($conflict, $attributes)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_SRC_CONFLICT',
                    "A page example cannot also set [$conflict].",
                );
            }
        }
        $src = trim($attributes['src']);
        $parts = parse_url($src);
        if (! str_starts_with($src, '/')
            || str_starts_with($src, '//')
            || preg_match('/[\x00-\x20\x7f]/', $src) === 1
            || $parts === false
            || isset($parts['scheme'])
            || isset($parts['host'])
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_SRC_UNSAFE',
                'A page example src must be a same-origin absolute path.',
            );
        }

        $normalized = trim(str_replace(["\r\n", "\r"], "\n", $markdown));
        // A page shown alone needs no file tabs.
        if (! $showSources && $normalized === '') {
            return ['src' => $src, 'sections' => []];
        }
        $chunks = preg_split('/^###\h+(.+?)\h*$/m', $normalized, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [''];
        $sections = [];
        for ($index = 1; $index + 1 < count($chunks); $index += 2) {
            $title = trim($chunks[$index]);
            $body = trim($chunks[$index + 1]);
            if ($body === '' || isset($sections[$title])) {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID',
                    "Page example source [$title] is empty or repeated.",
                );
            }
            $sections[$title] = $body;
        }
        if ($sections === [] || trim($chunks[0]) !== '') {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_PAGE_SOURCE_INVALID',
                'A page example must list its sources under ### headings and nothing before them.',
            );
        }

        return ['src' => $src, 'sections' => $sections];
    }

    private function sourceFence(string $source): string
    {
        preg_match_all('/`+/', $source, $backticks);
        preg_match_all('/~+/', $source, $tildes);
        $backtickLength = max(3, 1 + max(array_map('strlen', $backticks[0] ?: [''])));
        $tildeLength = max(3, 1 + max(array_map('strlen', $tildes[0] ?: [''])));

        return $tildeLength <= $backtickLength
            ? str_repeat('~', $tildeLength)
            : str_repeat('`', $backtickLength);
    }

    /** @return array<string,string> */
    private function exampleSources(string $markdown): array
    {
        $normalized = trim(str_replace(["\r\n", "\r"], "\n", $markdown));
        if (preg_match_all(
            '/(?:\A|\n)(?<fence>`{3,}|~{3,})(?<language>markdown|html|css|javascript|js)\h*\n(?<source>.*?)\n\k<fence>(?=\n|\z)/su',
            $normalized,
            $matches,
            PREG_SET_ORDER,
        ) < 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_FENCED_SOURCE_REQUIRED',
                'An example must contain fenced Markdown or HTML/CSS/JavaScript source.',
            );
        }

        $remainder = preg_replace(
            '/(?:\A|\n)(?<fence>`{3,}|~{3,})(?:markdown|html|css|javascript|js)\h*\n.*?\n\k<fence>(?=\n|\z)/su',
            '',
            $normalized,
        );
        if (trim((string) $remainder) !== '') {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_SOURCE_ONLY',
                'An example block may contain only fenced source blocks.',
            );
        }

        $sources = [];
        foreach ($matches as $match) {
            $language = match (strtolower($match['language'])) {
                'html' => 'HTML',
                'css' => 'CSS',
                'js', 'javascript' => 'JavaScript',
                default => 'Markdown',
            };
            if (isset($sources[$language])) {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_SOURCE_DUPLICATE',
                    "An example contains more than one [$language] source.",
                );
            }
            $sources[$language] = rtrim($match['source']);
        }

        return $sources;
    }

    /**
     * The frame document carries the example label as its title; the shell
     * localizes the default label and passes the page language and direction,
     * which the frame runtime applies to its root element. The iframe lists the
     * icon styles its own sources use, so the shell sends icon fonts up front
     * only to those frames; Smart components that render icons later are
     * reported by the frame runtime itself.
     *
     * @param  array<string,string>  $sources
     */
    private function renderExampleDocument(
        array $sources,
        ?string $baseHref = null,
        string $label = 'Example',
        bool $defaultLabel = true,
        ?ExampleLog $log = null,
        bool $ownTheme = false,
        bool $scroll = false,
    ): string {
        $document = '<!doctype html><html' . ($ownTheme ? ' data-docara-example-own-theme' : '') . ($scroll ? ' data-docara-example-fixed-height' : '') . '><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>' . $this->escapeHtml($label) . '</title>'
            . ($baseHref === null ? '' : '<base href="' . $this->escapeHtml($baseHref) . '">')
            // The frame clips at its edges, and a focus ring or a shadow is
            // drawn outside the element: a sample at the edge loses part of
            // its ring or shadow. The body keeps room for the ring's width and
            // offset, and above and below it for the preview's own padding,
            // which the page moves into the frame (--docara-example-inset) so
            // shadows draw there. The sides stay with the panel: the frame's
            // width is the sample's width, so its media queries and the
            // Framework's size ladder read the width the sample really has.
            . '<style>body{padding:calc(var(--docara-example-inset,0px) + var(--sf-focus--width,2px) + var(--sf-focus--offset,1px)) calc(var(--sf-focus--width,2px) + var(--sf-focus--offset,1px))}</style>'
            // The Framework sheets reach the frame after its content has
            // drawn in the browser's own look, and a control's transition
            // (a button's 100 ms background) would then run from that look:
            // a grey flash as a frame scrolls in, and a frame off the screen,
            // which draws nothing, keeps the start value. Transitions stay off
            // until the frame reports it is styled; the runtime then reads the
            // style once and removes this hold, so nothing animates from the
            // browser's look and later changes animate as before.
            . '<style data-docara-example-transition-hold>*,*::before,*::after{transition:none!important}</style>'
            . (isset($sources['CSS']) ? '<style>' . $sources['CSS'] . '</style>' : '')
            . ($ownTheme ? $this->exampleOwnThemeRuntime() : '')
            // The log runtime comes before the example's markup and script,
            // so it hears the first events and console calls.
            . ($log === null ? '' : $this->exampleLogRuntime($log))
            . '</head><body>' . $sources['HTML']
            . (isset($sources['JavaScript']) ? '<script>' . str_replace('</script', '<\\/script', $sources['JavaScript']) . '</script>' : '')
            . $this->exampleAutoHeightRuntime()
            . '</body></html>';
        $authored = implode("\n", $sources);
        $icons = [];
        if (preg_match('/sf-icon|material-symbols/i', $authored) === 1) {
            $icons[] = 'outlined';
        }
        if (str_contains($authored, 'sf-icon-rounded')) {
            $icons[] = 'rounded';
        }
        if (str_contains($authored, 'sf-icon-shape')) {
            $icons[] = 'shape';
        }

        return '<iframe title="' . $this->escapeHtml($label) . '"'
            . ($defaultLabel ? ' data-docara-example-default-label' : '')
            . ($icons === [] ? '' : ' data-docara-example-icons="' . implode(' ', $icons) . '"')
            // The document waits in data-docara-srcdoc: browsers load a srcdoc
            // frame at once even with loading="lazy", so the shell moves it to
            // srcdoc when the frame nears the screen. The document then
            // announces itself and the shell sizes the frame. A scrolling
            // frame (scroll=true) keeps its height and its scroll bars.
            . ($scroll ? ' data-docara-example-fixed-height' : '')
            . ' data-docara-example-frame data-sf-observer="ignore" class="w-full border-0 bg-surface-page" sandbox="allow-scripts allow-forms" allow="clipboard-write"' . ($scroll ? '' : ' scrolling="no"') . ' loading="lazy" data-docara-srcdoc="'
            . $this->escapeHtml($document) . '"></iframe>';
    }

    /** @param array<string, string> $attributes */
    private function exampleHeight(array $attributes): ?int
    {
        if (! array_key_exists('height', $attributes)) {
            return null;
        }
        $value = trim($attributes['height']);
        if (preg_match('/^[1-9][0-9]{1,3}$/', $value) !== 1 || (int) $value < 32 || (int) $value > 4000) {
            throw new PortableConfigurationException(
                'MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID',
                "Markdown component [example] has invalid [height] value [$value]: use whole pixels from 32 to 4000.",
            );
        }

        return (int) $value;
    }

    /**
     * Reads `scroll`: true keeps the frame at exactly `height` pixels and
     * lets its document scroll inside, as a page on a screen of that height.
     * The height is then required.
     *
     * @param  array<string,string>  $attributes
     */
    private function exampleScroll(array $attributes): bool
    {
        if (! array_key_exists('scroll', $attributes) || ! $this->attributeBoolean($attributes['scroll'], 'example', 'scroll')) {
            return false;
        }
        if (! array_key_exists('height', $attributes)) {
            throw new PortableConfigurationException(
                'MARKDOWN_EXAMPLE_SCROLL_HEIGHT_REQUIRED',
                'A scrolling example (scroll=true) needs a [height]: the frame keeps that height and its page scrolls inside.',
            );
        }

        return true;
    }

    /**
     * Reads `theme_switch`: true lets the example switch its own theme. The
     * Framework Loader's theme API is on in its frame, starting from the
     * page's theme; the page and the reader's stored choice stay as they are.
     *
     * @param  array<string,string>  $attributes
     */
    private function exampleOwnTheme(array $attributes): bool
    {
        return array_key_exists('theme_switch', $attributes)
            && $this->attributeBoolean($attributes['theme_switch'], 'example', 'theme_switch');
    }

    /**
     * Runs first in an example frame with its own theme, before any Framework
     * boot state: the Loader keeps the theme in an sf-theme cookie, and this
     * frame's cookies live only in its memory, so a theme chosen in the
     * example is never written to the site's cookies, even where the frame
     * could reach them. The frame runtime seeds the jar with the page's theme.
     */
    private function exampleOwnThemeRuntime(): string
    {
        return <<<'HTML'
<script data-docara-example-own-theme-runtime>(function(){var jar={};
try{Object.defineProperty(document,'cookie',{configurable:true,
get:function(){return Object.keys(jar).map(function(name){return name+'='+jar[name]}).join('; ')},
set:function(text){text=String(text);var pair=text.split(';')[0],at=pair.indexOf('=');if(at<1)return;var name=pair.slice(0,at).trim(),value=pair.slice(at+1).trim();
if(value===''||/;\s*max-age\s*=\s*(?:0|-)/i.test(text)||/;\s*expires\s*=[^;]*1970/i.test(text))delete jar[name];else jar[name]=value}})}catch(error){}
})();</script>
HTML;
    }

    /**
     * Reads an example's log parameters. `log` names the events recorded on
     * the example's root, `log_console=true` adds the Console tab (and turns
     * the log on by itself), `log_open=false` opens the log collapsed.
     * Without `log` or `log_console=true` the example has no log.
     *
     * @param  array<string,string>  $attributes
     */
    private function exampleLog(array $attributes): ?ExampleLog
    {
        $console = array_key_exists('log_console', $attributes)
            && $this->attributeBoolean($attributes['log_console'], 'example', 'log_console');
        $collapsed = array_key_exists('log_open', $attributes)
            && ! $this->attributeBoolean($attributes['log_open'], 'example', 'log_open');
        $events = [];
        if (array_key_exists('log', $attributes)) {
            $events = preg_split('/\s+/', trim($attributes['log']), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            if ($events === []
                || count($events) > ExampleLog::MAX_EVENTS
                || count(array_unique($events)) !== count($events)
                || array_filter($events, static fn (string $name): bool => ! ExampleLog::isEventName($name)) !== []
            ) {
                throw new PortableConfigurationException(
                    'MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID',
                    'Markdown component [example] has invalid [log] value [' . $attributes['log'] . ']: give 1 to '
                        . ExampleLog::MAX_EVENTS . ' different event names separated by spaces, such as "click sf-button-press".',
                );
            }
        }
        if ($events === [] && ! $console) {
            if (array_key_exists('log_open', $attributes) || array_key_exists('log_console', $attributes)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_EXAMPLE_LOG_REQUIRED',
                    'An example log option needs the log itself: name the events in [log] or set [log_console=true].',
                );
            }

            return null;
        }

        return new ExampleLog(array_values($events), $console, $collapsed);
    }

    /**
     * Runs in an example frame when the example has a log: records the named
     * events on the document, the example's own lines from
     * docara.example.log(name, detail) and, with the Console tab, the frame's
     * console.log/info/warn/error and uncaught errors. Each row goes to the
     * page as a docara:example-log message; the page checks that it comes
     * from one of its example frames and writes it into that example's log.
     */
    private function exampleLogRuntime(ExampleLog $log): string
    {
        $configuration = json_encode($log->frameConfiguration(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

        return '<script data-docara-example-log-runtime>(function(){var config=' . $configuration . ';' . <<<'JS'
function cut(text,limit){text=String(text);return text.length>limit?text.slice(0,limit-1)+'…':text}
function value(item){
if(item===null)return 'null';
var type=typeof item;
if(type==='string')return '"'+cut(item,40)+'"';
if(type==='number'||type==='boolean'||type==='bigint'||type==='undefined')return String(item);
if(type==='function')return 'ƒ';
if(item&&item.nodeType===1)return '<'+String(item.tagName).toLowerCase()+'>';
if(Array.isArray(item))return '['+item.length+']';
return '{…}';
}
function detail(item){
if(item===undefined||item===null||item==='')return '';
if(typeof item!=='object'||item.nodeType===1)return value(item);
if(item instanceof Error)return cut((item.name||'Error')+': '+item.message,120);
if(Array.isArray(item))return '['+item.slice(0,4).map(value).join(', ')+(item.length>4?', …':'')+']';
var keys=Object.keys(item);
return '{'+keys.slice(0,4).map(function(key){return key+': '+value(item[key])}).join(', ')+(keys.length>4?', …':'')+'}';
}
function eventDetail(event){
if(event.detail!==null&&typeof event.detail==='object')return detail(event.detail);
if(typeof CustomEvent==='function'&&event instanceof CustomEvent)return detail(event.detail);
var target=event.target;
if(!target||target.nodeType!==1)return '';
target=target.closest&&target.closest('a,button,input,select,textarea,summary,label,[role],[tabindex]')||target;
var text=(target.textContent||'').trim().replace(/\s+/g,' ');
return '<'+String(target.tagName).toLowerCase()+'>'+(text?' '+cut(text,40):'');
}
function post(tab,level,name,text){
try{parent.postMessage({type:'docara:example-log',tab:tab,level:level,name:cut(name,80),detail:cut(text,300)},'*')}catch(error){}
}
config.events.forEach(function(name){
window.addEventListener(name,function(event){post('events','',event.type,eventDetail(event))},true);
});
var api=window.docara=window.docara&&typeof window.docara==='object'?window.docara:{};
api.example=api.example&&typeof api.example==='object'?api.example:{};
api.example.log=function(name,data){post('events','',String(name),detail(data))};
if(!config.console)return;
var busy=false;
['log','info','warn','error'].forEach(function(level){
var original=console[level];
if(typeof original!=='function')return;
console[level]=function(){
var result=original.apply(console,arguments);
if(!busy){busy=true;try{post('console',level,level,Array.prototype.map.call(arguments,function(item){return typeof item==='string'?item:detail(item)}).join(' '))}finally{busy=false}}
return result;
};
});
window.addEventListener('error',function(event){post('console','error','error',event.message||'Error')});
window.addEventListener('unhandledrejection',function(event){post('console','error','error',detail(event.reason)||'Unhandled rejection')});
})();</script>
JS;
    }

    private function exampleAutoHeightRuntime(): string
    {
        return <<<'HTML'
<script data-docara-example-resize>(function(){
var body=document.body,lastHeight=0,scheduled=false,frameworkScriptSources={},pageHeight=0;
/* The frame document has a <base href> to its example folder, so a link to #part would load that folder in the frame and blank the example. A same-document link stays in the example: it scrolls to its target, if the example has one. An example that handles the click itself keeps it. */
document.addEventListener('click',function(event){
if(event.defaultPrevented||event.button!==0||event.metaKey||event.ctrlKey||event.shiftKey||event.altKey)return;
var link=event.target&&event.target.closest?event.target.closest('a[href]'):null;
var href=link?link.getAttribute('href')||'':'';
if(href.charAt(0)!=='#'||(link.target&&link.target!=='_self'))return;
event.preventDefault();
var id=href.slice(1),target=null;
try{id=decodeURIComponent(id)}catch(error){}
if(id!=='')target=document.getElementById(id)||document.getElementsByName(id)[0]||null;
if(target&&target.scrollIntoView)target.scrollIntoView({block:'nearest'});
});
/* An example with its own theme (theme_switch=true) takes the page's theme until the reader switches it inside the example; from then on the frame keeps its own. */
var ownTheme=document.documentElement.hasAttribute('data-docara-example-own-theme'),ownThemeChosen=false,pageTheme='';
function applyFrameTheme(theme){
document.documentElement.classList.remove('theme-light','theme-dark');
document.documentElement.classList.add('theme-'+theme);
/* Framework colours are light-dark() pairs, which follow the used colour scheme. The frame takes the page's theme, not the reader's system setting. */
document.documentElement.style.colorScheme=theme;
body.classList.remove('theme-light','theme-dark');
body.classList.add('theme-'+theme);
}
if(ownTheme){
window.addEventListener('sf-theme-change',function(event){
var theme=event.detail&&event.detail.theme==='dark'?'dark':'light';
/* The Loader announces the page's theme too, when it starts and when the page's theme reaches it; any other preference is the reader's choice in the example. */
if(!event.detail||event.detail.preference!==pageTheme)ownThemeChosen=true;
applyFrameTheme(theme);
measureSettled();
});
}
function applyPageTheme(theme){
if(!ownTheme){applyFrameTheme(theme);return}
if(ownThemeChosen)return;
/* The Loader reads the frame's own cookie jar (the own-theme runtime), never the site's. */
pageTheme=theme;
try{document.cookie='sf-theme='+theme+'; path=/'}catch(error){}
try{if(window.SF&&SF.Loader&&typeof SF.Loader.checkTheme==='function')SF.Loader.checkTheme()}catch(error){}
applyFrameTheme(theme);
}
/* Marks the document as an example frame for the Framework icon runtime, which then asks the shell for the full icon font instead of fetching it. */
document.documentElement.setAttribute('data-docara-example-frame','');
/* A scrolling example (scroll=true) is a page on a screen of the frame's fixed height: its document scrolls inside. Any other frame takes its content's height and never scrolls. */
var scrollFrame=document.documentElement.hasAttribute('data-docara-example-fixed-height');
if(!scrollFrame){
document.documentElement.style.overflow='hidden';
body.style.overflow='hidden';
}
/* A form in the frame submits (sandbox allow-forms), so its submit event reaches the example. A submission the example leaves to the browser would load the example's folder into the frame and blank it, so the frame cancels it after the example's own handlers. */
addEventListener('submit',function(event){if(!event.defaultPrevented)event.preventDefault()});
/* A wheel turned over a part of the example that scrolls stays in the example, as with overscroll-behavior: contain: at that part's edge the page does not scroll on. The frame's root never scrolls and a contain rule on it would hold the wheel over every example, so the frame cancels the wheel only when the first scrolling part under the pointer, on the wheel's axis, is at its edge. A wheel over the rest of the example scrolls the page. In a scrolling example the part's edge hands the wheel to the example's own page while that page can still scroll that way; the page's own edge hands it to the documentation, as a frame does. */
addEventListener('wheel',function(event){
if(event.defaultPrevented||event.ctrlKey)return;
var dx=event.deltaX,dy=event.deltaY,path=typeof event.composedPath==='function'?event.composedPath():[event.target];
if(event.shiftKey&&!dx){dx=dy;dy=0}
var vertical=Math.abs(dy)>=Math.abs(dx),delta=vertical?dy:dx;
if(!delta)return;
for(var index=0;index<path.length;index++){
var node=path[index];
if(!node||node.nodeType!==1||node===body||node===document.documentElement)continue;
var style=getComputedStyle(node),range=vertical?node.scrollHeight-node.clientHeight:node.scrollWidth-node.clientWidth;
if(!/^(auto|scroll)$/.test(vertical?style.overflowY:style.overflowX)||range<=1)continue;
var position=vertical?node.scrollTop:(style.direction==='rtl'?range+node.scrollLeft:node.scrollLeft);
if(delta>0?position>=range-1:position<=0){if(!rootRoom(vertical,delta))event.preventDefault()}
return;
}
},{passive:false});
function rootRoom(vertical,delta){
if(!scrollFrame)return false;
var root=document.scrollingElement||document.documentElement,range=vertical?root.scrollHeight-root.clientHeight:root.scrollWidth-root.clientWidth;
if(range<=1)return false;
var position=vertical?root.scrollTop:Math.abs(root.scrollLeft);
if(!vertical&&getComputedStyle(root).direction==='rtl')position=range-position;
return delta>0?position<range-1:position>0;
}
function applyDesignEnvironment(data){
var root=document.documentElement,tokens=data&&data.designTokens&&typeof data.designTokens==='object'?data.designTokens:{},names=Object.keys(tokens).sort().slice(0,4096),declarations=[];
names.forEach(function(name){
var value=tokens[name];
if(!/^--sf-[a-z0-9_\\/.-]+$/.test(name)||typeof value!=='string'||value===''||value.length>512||/url\s*\(|@import|expression\s*\(|[{};<]|\/\*/i.test(value))return;
/* A token name such as --sf-space-1/3 is escaped for the rule's text (--sf-space-1\\/3). */
declarations.push((typeof CSS==='object'&&CSS&&typeof CSS.escape==='function'?CSS.escape(name):name.replace(/[^a-zA-Z0-9_-]/g,function(character){return '\\'+character}))+':'+value);
});
/* The page's design tokens enter at the lowest priority too: one :where(:root) rule ahead of every stylesheet. Being outside the Framework's cascade layers it still wins over the Framework's own token defaults in the frame, while the example's own styles and the reader settings applied inside the frame win over it. */
var tokenStyle=document.getElementById('docara-example-tokens');
if(!tokenStyle){tokenStyle=document.createElement('style');tokenStyle.id='docara-example-tokens';(document.head||root).insertBefore(tokenStyle,(document.head||root).firstChild)}
/* Each declaration starts on its own line, so a value with an unclosed string or a trailing backslash spoils only itself. */
tokenStyle.textContent=declarations.length?':where(:root){'+declarations.join('\n;')+'}':'';
/* The page's root font size enters at the lowest priority, in a :where() rule ahead of every stylesheet, so the reader text-scale setting and the example's own styles still win inside the frame. */
if(typeof data.rootFontSize==='string'&&/^\d+(?:\.\d+)?px$/.test(data.rootFontSize)){var rootFont=document.getElementById('docara-example-root-font');if(!rootFont){rootFont=document.createElement('style');rootFont.id='docara-example-root-font';(document.head||root).insertBefore(rootFont,(document.head||root).firstChild)}rootFont.textContent=':where(html){font-size:'+data.rootFontSize+'}'}
/* The preview's padding, moved into the frame so a shadow at the sample's edge draws in it; 0 in the viewer, where the frame takes a device width. */
if(typeof data.inset==='string'&&/^\d+(?:\.\d+)?px$/.test(data.inset)){root.style.setProperty('--docara-example-inset',data.inset)}
/* The frame takes the page's font families with the other tokens. Its opaque origin cannot fetch site fonts without CORS, so the shell sends the faces the frame's text needs as bytes; a face it cannot send falls back to the family's local faces. */
}
/* An icon font comes to the frame as bytes, behind a blob URL in its @font-face rule. The face is also added to document.fonts from the bytes, loaded at once, so the Framework, which marks an icon loaded when its face is in document.fonts, sees it without a fetch. Text fonts stay with their rules. */
var registeredIconFaces={};
function registerIconFaces(content,font){
if(typeof FontFace!=='function'||!document.fonts||typeof document.fonts.add!=='function'||registeredIconFaces[font.token])return;
var rules=content.match(/@font-face\s*\{[^}]*\}/gi)||[];
rules.forEach(function(rule){
if(rule.indexOf(font.token)===-1)return;
var clean=rule.replace(/\\(["'])/g,'$1'),family=/font-family\s*:\s*["']?([^"';}]+)/i.exec(clean);
if(!family||!/^Material (?:Symbols|Icons)/i.test(family[1].trim()))return;
var descriptors={},names={'font-weight':'weight','font-style':'style','font-stretch':'stretch','unicode-range':'unicodeRange','font-display':'display'};
Object.keys(names).forEach(function(name){var match=new RegExp(name+'\\s*:\\s*([^;}]+)','i').exec(clean);if(match)descriptors[names[name]]=match[1].trim()});
try{var face=new FontFace(family[1].trim(),font.bytes,descriptors);document.fonts.add(face);registeredIconFaces[font.token]=true;face.load().catch(function(){})}catch(error){}
});
}
/* The frame counts as styled once its text face has loaded too, at most a second later, so the shell keeps the inline preview until the example draws in the page's font (weight 500, as on labels). */
function textFontLoaded(){
if(!document.fonts||typeof document.fonts.load!=='function')return Promise.resolve();
var family='';try{family=getComputedStyle(body).fontFamily}catch(error){}
var load;try{load=document.fonts.load('500 1em '+(family||'"Inter Variable"'))}catch(error){return Promise.resolve()}
return Promise.race([Promise.resolve(load).catch(function(){}),new Promise(function(resolve){setTimeout(resolve,1000)})]);
}
function applyEnvironment(data){
var theme=data.theme==='dark'?'dark':'light',direction=data.direction==='rtl'?'rtl':'ltr';
applyDesignEnvironment(data);
document.documentElement.style.minHeight='0';
document.documentElement.style.height='auto';
body.style.minHeight='0';
body.style.height='auto';
applyPageTheme(theme);
document.documentElement.dir=direction;
body.dir=direction;
if(typeof data.lang==='string'&&/^[A-Za-z]{2,8}(?:-[A-Za-z0-9]{1,8})*$/.test(data.lang)){document.documentElement.lang=data.lang}
if(typeof data.title==='string'&&data.title!==''&&data.title.length<=200){document.title=data.title}
var currentInlineStyles=Array.from(document.querySelectorAll('style[data-docara-example-framework-inline-style]')).map(function(style){return style.getAttribute('data-docara-example-framework-inline-style')});
(Array.isArray(data.inlineStyles)?data.inlineStyles:[]).forEach(function(item){
if(!item||typeof item.key!=='string'||typeof item.content!=='string'||item.content===''||currentInlineStyles.indexOf(item.key)!==-1)return;
var style=document.createElement('style');
var content=item.content;
(Array.isArray(item.fonts)?item.fonts:[]).forEach(function(font){
if(!font||typeof font.token!=='string'||!(font.bytes instanceof ArrayBuffer))return;
var blobUrl=URL.createObjectURL(new Blob([font.bytes],{type:typeof font.type==='string'?font.type:'font/woff2'}));
registerIconFaces(content,font);
content=content.split(font.token).join(blobUrl);
});
style.textContent=content;
style.setAttribute('data-docara-example-framework-inline-style',item.key);
document.head.appendChild(style);
currentInlineStyles.push(item.key);
});
var current=Array.from(document.querySelectorAll('link[data-docara-example-framework-style]')).map(function(link){return link.href});
var styleLoads=[];
(Array.isArray(data.stylesheets)?data.stylesheets:[]).forEach(function(href){
if(typeof href!=='string'||current.indexOf(href)!==-1)return;
var link=document.createElement('link');
link.rel='stylesheet';
link.href=href;
link.setAttribute('data-docara-example-framework-style','');
styleLoads.push(new Promise(function(resolve){
link.addEventListener('load',function(){measureSettled();resolve()},{once:true});
link.addEventListener('error',resolve,{once:true});
}));
document.head.appendChild(link);
current.push(link.href);
});
var stylesApplied=Promise.all(styleLoads).then(function(){
applyDesignEnvironment(data);
var currentInline=Array.from(document.querySelectorAll('script[data-docara-example-framework-inline-script]')).map(function(script){return script.getAttribute('data-docara-example-framework-inline-script')});
(Array.isArray(data.inlineScripts)?data.inlineScripts:[]).forEach(function(item){
if(!item||typeof item.key!=='string'||typeof item.content!=='string'||item.content===''||currentInline.indexOf(item.key)!==-1)return;
var script=document.createElement('script');
var content=item.content;
(Array.isArray(item.fonts)?item.fonts:[]).forEach(function(font){
if(!font||typeof font.token!=='string'||!(font.bytes instanceof ArrayBuffer))return;
var blobUrl=URL.createObjectURL(new Blob([font.bytes],{type:typeof font.type==='string'?font.type:'font/woff2'}));
registerIconFaces(content,font);
content=content.split(font.token).join(blobUrl);
});
script.textContent=content;
script.setAttribute('data-docara-example-framework-inline-script',item.key);
document.head.appendChild(script);
currentInline.push(item.key);
});
measureSettled();
});
var currentBoot=Array.from(document.querySelectorAll('script[data-docara-example-framework-boot]')).map(function(script){return script.getAttribute('data-docara-example-framework-boot')});
/* Boot state (storage fallback, sfPath, boot config, preloaded registry) must exist before Core runs. */
(Array.isArray(data.bootScripts)?data.bootScripts:[]).forEach(function(item){
if(!item||typeof item.key!=='string'||typeof item.content!=='string'||item.content===''||currentBoot.indexOf(item.key)!==-1)return;
var script=document.createElement('script');
script.textContent=item.content;
script.setAttribute('data-docara-example-framework-boot',item.key);
document.head.appendChild(script);
currentBoot.push(item.key);
});
/* The page turns the Framework preloader off in its own preference script, which a frame does not get: without it a slow load covers the finished example with the preloader. */
window.SF_BOOT_CONFIG=window.SF_BOOT_CONFIG||{};window.SF_BOOT_CONFIG.preloader={enabled:false};
/* The page's boot state turns the Loader's theme off (Docara resolves the page theme itself); an example with its own theme keeps the Loader's theme API, which then works on this frame alone. */
if(ownTheme&&window.SF_BOOT_CONFIG&&window.SF_BOOT_CONFIG.theme===false){delete window.SF_BOOT_CONFIG.theme}
var scriptsLoaded=loadFrameworkScripts(Array.isArray(data.scripts)?data.scripts:[],data.scriptTexts&&typeof data.scriptTexts==='object'?data.scriptTexts:{});
/* Once the page's styles are in and the Framework scripts have run, the frame looks like the page: the shell may then show it in a responsive check instead of the inline preview. */
if((Array.isArray(data.stylesheets)&&data.stylesheets.length)||(Array.isArray(data.inlineStyles)&&data.inlineStyles.length)){
environmentStyled=true;
Promise.all([stylesApplied,scriptsLoaded]).then(textFontLoaded).then(function(){setTimeout(function(){releaseTransitionHold();parent.postMessage({type:'docara:example-styled'},'*')},50)});
}else if(!environmentStyled){releaseTransitionHold()}
}
/* The frame's transitions are held off until its styles are in (data-docara-example-transition-hold), so a control does not animate from the browser's look it drew before the sheets came. Reading the style with the hold still in place makes the styled values the start of any later change; removing the hold then changes only transition, so nothing animates. An environment without styles releases the hold at once, and a frame that hears no environment releases it after ten seconds. */
var environmentStyled=false;
function releaseTransitionHold(){
var hold=document.querySelector('style[data-docara-example-transition-hold]');
if(!hold)return;
try{getComputedStyle(body).color;body.offsetHeight}catch(error){}
hold.remove();
}
setTimeout(function(){if(!environmentStyled)releaseTransitionHold()},10000);
/* The Framework scripts go in all at once. A script inserted with async=false is fetched at once and still runs after every async=false script inserted before it, in this and in later environments, so Core runs after the scripts it needs, as on the page. The frame's opaque origin shares no cache with the page, so waiting for each script before asking for the next cost a round trip per script. The page sends the text of the scripts it could read: such a script runs from a blob URL made in the frame, which keeps its place in that order and its load event, and gives Core's script loader the src it reads as it starts. Core does not recognise a blob URL as its own and takes its base from sfPath, set by the boot state, so the chunks it loads itself come from the page's Framework files, as before. A script the page could not read loads by its URL. */
function loadFrameworkScripts(sources,texts){
var loads=[];
texts=texts||{};
Array.from(document.querySelectorAll('script[data-docara-example-framework-script]')).forEach(function(script){frameworkScriptSources[script.getAttribute('data-docara-example-framework-script')||script.src]=true});
sources.forEach(function(src){
if(typeof src!=='string'||frameworkScriptSources[src])return;
frameworkScriptSources[src]=true;
var script=document.createElement('script'),text=Object.prototype.hasOwnProperty.call(texts,src)&&typeof texts[src]==='string'?texts[src]:'',blob='';
if(text!==''){try{blob=URL.createObjectURL(new Blob([text],{type:'text/javascript'}))}catch(error){blob=''}}
script.src=blob||src;
script.async=false;
script.setAttribute('data-docara-example-framework-script',src);
if(blob){var revoke=function(){URL.revokeObjectURL(blob)};script.addEventListener('load',revoke,{once:true});script.addEventListener('error',revoke,{once:true})}
script.addEventListener('load',measureSettled,{once:true});
loads.push(new Promise(function(resolve){script.addEventListener('load',resolve,{once:true});script.addEventListener('error',resolve,{once:true})}));
document.head.appendChild(script);
});
return Promise.all(loads);
}
function measure(){
if(scheduled)return;
scheduled=true;
requestAnimationFrame(function(){
scheduled=false;
measureNow();
});
}
/* Offscreen sandboxed frames get no animation frames, so timers measure directly to size them before they scroll into view. */
var layerPlaces=typeof WeakMap==='function'?new WeakMap():{get:function(){},set:function(){}};
/* Typed OM tells a layer whose top is auto and bottom is set; elsewhere a layer that moves by exactly the frame's growth is taken as pinned. */
/* A notification area is capped at the frame's height and squeezes its messages in a short frame; without the cap it shows the height it needs. The cap comes back before anything paints, and the observer drops the change. A phone sheet docked to the frame's bottom, such as a Framework menu or settings sheet, is capped at the frame's height less its top gap, and so is the list that scrolls inside it: both caps are lifted, or the sheet would stay as short as the frame. */
function naturalBlockSize(layer){var parts=[layer],saved,size;Array.from(layer.querySelectorAll('*')).forEach(function(part){if(part.scrollHeight>part.clientHeight+1&&/^(auto|scroll)$/.test(getComputedStyle(part).overflowY))parts.push(part)});saved=parts.map(function(part){var kept=[part.style.getPropertyValue('max-block-size'),part.style.getPropertyPriority('max-block-size')];part.style.setProperty('max-block-size','none','important');return kept});size=Math.max(layer.getBoundingClientRect().height,layer.scrollHeight);parts.forEach(function(part,index){if(saved[index][0])part.style.setProperty('max-block-size',saved[index][0],saved[index][1]);else part.style.removeProperty('max-block-size')});if(bodyObserver)bodyObserver.takeRecords();return size}
/* A positioned menu is fitted to the room the frame has: its positioner writes a max-height, and with too little room below its field it flips above it, squeezed. Its natural size is its height without that inline cap, under its stylesheet's own caps. */
function naturalMenuSize(layer){var value=layer.style.getPropertyValue('max-height'),priority=layer.style.getPropertyPriority('max-height'),size;if(value==='')return layer.getBoundingClientRect().height;layer.style.removeProperty('max-height');size=layer.getBoundingClientRect().height;layer.style.setProperty('max-height',value,priority);if(bodyObserver)bodyObserver.takeRecords();return size}
/* A full-screen viewer, such as a gallery's lightbox (an open dialog or popover, or a fixed block holding a dialog), takes the frame's whole viewport and sizes itself to it: if it counted, the frame would grow, the viewer with it, and the frame would chase it. It shows at the frame's current height and does not feed it. */
function fillsFrame(rect){return rect.top<=1&&rect.bottom>=innerHeight-1&&rect.height>=innerHeight-2}
function bottomPinned(layer){try{var map=layer.computedStyleMap();return map.get('position').toString()==='fixed'&&map.get('top').toString()==='auto'&&map.get('bottom').toString()!=='auto'}catch(error){return false}}
function measureNow(){
var style=getComputedStyle(body),rect=body.getBoundingClientRect();
var marginTop=parseFloat(style.marginTop)||0,marginBottom=parseFloat(style.marginBottom)||0;
var contentTop=rect.top-marginTop,contentBottom=rect.bottom+marginBottom,pinnedExtent=0;
Array.from(body.children).forEach(function(child){
/* An open popover or dialog is measured with the top layer below. */
var open=false;try{open=child.matches(':popover-open,dialog[open]')}catch(error){}if(open)return;
var childRect=child.getBoundingClientRect(),childStyle=getComputedStyle(child);
if(childStyle.position==='fixed'&&fillsFrame(childRect)&&(child.matches('[role=dialog],[aria-modal=true]')||child.querySelector('[role=dialog],[aria-modal=true]')))return;
/* A block fixed to the frame's bottom edge, such as a toast container, moves down as far as the frame grows: it counts with its own height and its gap to that edge, and an empty one not at all. */
if(childStyle.position==='fixed'&&bottomPinned(child)){if(childRect.height>0)pinnedExtent=Math.max(pinnedExtent,Math.max(0,innerHeight-childRect.bottom)+naturalBlockSize(child));return}
contentTop=Math.min(contentTop,childRect.top-(parseFloat(childStyle.marginTop)||0));
contentBottom=Math.max(contentBottom,childRect.bottom+(parseFloat(childStyle.marginBottom)||0));
});
contentBottom=Math.max(contentBottom,contentTop+pinnedExtent);
/* An open menu or dialog sits in the top layer, which a frame clips at its own height, and a positioned menu shrinks to the room it has. The frame grows to the layer's full height, so the menu gets its natural size: the part a scrolling list hides counts too. */
var layers=[],flowBottom=contentBottom,overlays=[];try{layers=Array.from(document.querySelectorAll(':popover-open,dialog[open]'))}catch(error){}
/* A squeezed menu (smaller than its natural size) asks for room for that size below the frame's flow, as much as the page's screen would give it there: in that room it opens below its field at full size, and the next measure keeps just the room it takes. The page shows only the menu's drawn box over what follows, so the room it asked for and does not fill takes no presses. A menu on a narrow screen and one on a desktop width are measured the same way. */
/* A layer pinned to the frame's bottom edge, such as a notification area, moves down as far as the frame grows: it needs its own height and its gap to that edge, not room below its bottom, or the frame would chase it. Its top gap is the room its cap leaves above it, at least 12: a sheet capped at the frame's height less 24 needs those 24 to show whole. A sheet taller than the page's screen stops at the screen's height and scrolls inside, as on a phone. */
layers.forEach(function(layer){var layerRect=layer.getBoundingClientRect();if(fillsFrame(layerRect))return;var seen=layerPlaces.get(layer),viewport=innerHeight;if(!seen){seen={pinned:bottomPinned(layer)};layerPlaces.set(layer,seen)}else if(seen.viewport!==viewport&&Math.abs((layerRect.top-seen.top)-(viewport-seen.viewport))<1)seen.pinned=true;seen.viewport=viewport;seen.top=layerRect.top;if(seen.pinned){var below=Math.max(0,viewport-layerRect.bottom),cap=parseFloat(getComputedStyle(layer).maxBlockSize),gap=Math.max(12,Number.isFinite(cap)&&cap<viewport?viewport-cap-below:0),need=naturalBlockSize(layer)+gap;if(pageHeight>0)need=Math.min(need,Math.max(pageHeight-below,layerRect.height+gap));contentBottom=Math.max(contentBottom,contentTop+below+need);return}var drawn=layerRect.bottom+12,reach=drawn,open=false;try{open=layer.matches(':popover-open')}catch(error){}var natural=open?naturalMenuSize(layer):layerRect.height;if(natural>layerRect.height+1){var room=Math.max(layerRect.height,Math.min(natural,pageHeight>0?pageHeight:(screen&&screen.availHeight)||layerRect.height));reach=Math.max(reach,flowBottom+room+12)}if(reach>contentBottom)contentBottom=reach;overlays.push([Math.floor(layerRect.left-12),Math.floor(layerRect.top-contentTop-12),Math.ceil(layerRect.right+12),Math.ceil(drawn-contentTop)])});
var height=Math.ceil(Math.max(0,contentBottom-contentTop)),flow=Math.ceil(Math.max(0,flowBottom-contentTop)),report=height+'/'+flow+'/'+overlays.join(';');
if(report===lastHeight)return;
lastHeight=report;
/* The page lays the frame out at its flow height and shows an open menu's room over what follows, so the menu does not push the page down. */
parent.postMessage({type:'docara:example-height',height:height,flow:flow,overlays:overlays},'*');
}
function measureSettled(){
measure();
requestAnimationFrame(measure);
setTimeout(measureNow,100);
}
/* Icon fonts are large, so the shell sends them only to a frame that shows icons. Markup that names icons is known from the source; Smart components render theirs later, so the frame reports each icon style once it appears. */
var reportedIcons={},iconScan=null;
function scanIcons(root,found){
if(root.querySelector('sf-icon,.sf-icon,[class*="material-symbols"]'))found.outlined=true;
if(root.querySelector('.sf-icon-rounded'))found.rounded=true;
if(root.querySelector('.sf-icon-shape'))found.shape=true;
root.querySelectorAll('*').forEach(function(element){if(element.shadowRoot)scanIcons(element.shadowRoot,found)});
}
function reportIcons(){
iconScan=null;
var found={};
scanIcons(document,found);
var icons=Object.keys(found).filter(function(token){return !reportedIcons[token]});
if(!icons.length)return;
icons.forEach(function(token){reportedIcons[token]=true});
parent.postMessage({type:'docara:example-icons',icons:icons},'*');
}
function scheduleIconReport(){if(iconScan===null)iconScan=setTimeout(reportIcons,50)}
if(typeof MutationObserver==='function')new MutationObserver(scheduleIconReport).observe(document.documentElement,{childList:true,subtree:true,attributes:true,attributeFilter:['class']});
addEventListener('load',scheduleIconReport);
addEventListener('load',measureSettled);
addEventListener('resize',measureSettled);
/* A popover's toggle does not bubble; the capture phase sees every one. */
document.addEventListener('toggle',measureSettled,true);
/* A press on the page outside this frame closes what a press outside would close here: an open auto or hint popover, and a dialog that closes on any press (closedby="any"); a modal dialog without it and a manual popover stay. While a popover is still open, a component that closes on Escape (a Framework menu shows a manual popover) gets an Escape keydown at the focused element, as from the keyboard, once per open level (Escape closes the top one), up to six; a dialog left open alone gets none, so a press on the page never closes a modal, and neither does a notification area pinned to the frame's bottom edge, which is no menu. */
function dismissLayers(){
var layers=[];try{layers=Array.from(document.querySelectorAll(':popover-open'))}catch(error){}
layers.forEach(function(layer){var kind=layer.popover||layer.getAttribute('popover');if(kind===''||kind==='auto'||kind==='hint'){try{layer.hidePopover()}catch(error){}}});
Array.from(document.querySelectorAll('dialog[open]')).forEach(function(dialog){if((dialog.closedBy||dialog.getAttribute('closedby'))!=='any')return;try{if(typeof dialog.requestClose==='function')dialog.requestClose();else dialog.close()}catch(error){}});
for(var round=0;round<6;round++){
var open=[];try{open=Array.from(document.querySelectorAll(':popover-open'))}catch(error){}
if(!open.some(function(layer){var seen=layerPlaces.get(layer);return !(seen&&seen.pinned)&&!bottomPinned(layer)}))return;
var target=document.activeElement&&document.activeElement!==document.documentElement?document.activeElement:body;
target.dispatchEvent(new KeyboardEvent('keydown',{key:'Escape',code:'Escape',keyCode:27,which:27,bubbles:true,cancelable:true,composed:true}))}
}
addEventListener('message',function(event){
if(event.source===parent&&event.data&&event.data.type==='docara:example-dismiss'){dismissLayers();return}
if(event.source===parent&&event.data&&event.data.type==='docara:example-measure'){
applyEnvironment(event.data);
if(Number.isFinite(event.data.pageHeight)&&event.data.pageHeight>0)pageHeight=event.data.pageHeight;
lastHeight=-1;
measureSettled();
scheduleIconReport();
}
});
if(typeof ResizeObserver==='function')new ResizeObserver(measure).observe(body);
if(typeof ResizeObserver==='function')new ResizeObserver(measure).observe(document.documentElement);
var bodyObserver=null;
if(typeof MutationObserver==='function'){bodyObserver=new MutationObserver(measure);bodyObserver.observe(body,{childList:true,subtree:true,attributes:true,characterData:true})}
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(measureSettled);
measureSettled();
/* A fresh frame document holds nothing yet; this asks the shell for the whole environment. */
parent.postMessage({type:'docara:example-ready'},'*');
})();</script>
HTML;
    }

    /** @param array<string,string> $attributes */
    private function renderEmbed(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'embed');
        $ratio = $this->catalogueChoice($attributes['ratio'] ?? '16/9', 'embed', 'ratio');
        $provider = $this->catalogueChoice($attributes['provider'] ?? 'generic', 'embed', 'provider');
        $consent = $this->catalogueChoice($attributes['consent'] ?? 'required', 'embed', 'consent');
        $id = trim($attributes['id'] ?? '');
        if ($id !== '' && preg_match('/\A[A-Za-z0-9._-]{1,80}\z/D', $id) !== 1) {
            throw new PortableConfigurationException('MARKDOWN_EMBED_ID_INVALID', 'An embed id contains unsupported characters.');
        }
        $title = trim($attributes['label'] ?? 'Embedded content');
        $content = trim((string) $rendered);
        if (preg_match('/^<p><a href="(?<url>[^"]+)"[^>]*>(?<label>.*)<\/a><\/p>$/su', $content, $match) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_EMBED_LINK_REQUIRED',
                'An embed block must contain exactly one Markdown link.',
            );
        }
        $this->assertSafeUrl($match['url'], 'MARKDOWN_EMBED_URL_UNSAFE');
        $this->assertEmbedPolicy($provider, $consent, $match['url']);
        $loadLabel = trim(strip_tags(html_entity_decode((string) $match['label'], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($loadLabel === '') {
            throw new PortableConfigurationException(
                'MARKDOWN_EMBED_LABEL_REQUIRED',
                'An embed link requires a visible loading label.',
            );
        }

        $url = $this->escapeHtml($match['url']);
        $common = ' title="' . $this->escapeHtml($title)
            . '" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" sandbox="allow-scripts allow-same-origin allow-presentation" allowfullscreen';
        $content = $consent === 'none'
            ? '<iframe src="' . $url . '"' . $common . '></iframe>'
            : '<div class="w-full h-full flex flex-col items-cross-center content-main-center gap-1 p-2 text-center" data-docara-embed-consent>'
                . '<button type="button" class="sf-button sf-button--default sf-button--primary sf-button--size-1" data-docara-embed-load>'
                . $this->escapeHtml($loadLabel) . '</button>'
                . '</div><template data-docara-embed-template><iframe data-src="' . $url . '"' . $common . '></iframe></template>';

        return '<div data-docara-block="embed" data-provider="' . $provider . '" data-consent="' . $consent
            . '"' . ($id !== '' ? ' id="' . $this->escapeHtml($id) . '"' : '')
            . ' class="' . $this->aspectRatioClass($ratio)
            . ' overflow-hidden bg-surface-container radius-surface m-bottom-1">' . $content . '</div>';
    }

    /** @param array<string,string> $attributes */
    private function renderInternalPreview(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'internal_preview');
        $size = $this->catalogueChoice($attributes['size'] ?? 'normal', 'internal_preview', 'size');
        // Without a title the frame gets the English default and a marker; the
        // builder replaces both with the page language's string.
        $defaultTitle = ! array_key_exists('title', $attributes);
        $title = trim($attributes['title'] ?? self::INTERNAL_PREVIEW_DEFAULT_TITLE);
        if ($title === '') {
            throw new PortableConfigurationException(
                'MARKDOWN_INTERNAL_PREVIEW_TITLE_REQUIRED',
                'An internal preview requires a visible iframe title.',
            );
        }
        $content = trim((string) $rendered);
        if (preg_match('/^<p><a href="(?<url>[^"]+)"[^>]*>(?<label>.*)<\/a><\/p>$/su', $content, $match) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_INTERNAL_PREVIEW_LINK_REQUIRED',
                'An internal preview must contain exactly one Markdown link.',
            );
        }
        $url = html_entity_decode((string) $match['url'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $parts = parse_url($url);
        if (! str_starts_with($url, '/')
            || str_starts_with($url, '//')
            || preg_match('/[\x00-\x20\x7f]/', $url) === 1
            || $parts === false
            || isset($parts['scheme'])
            || isset($parts['host'])
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_INTERNAL_PREVIEW_URL_UNSAFE',
                'An internal preview link must be a same-origin absolute path.',
            );
        }

        return '<div data-docara-block="internal-preview" class="docara-example-preview bg-surface-page border border-outline-variant radius-surface overflow-hidden"'
            . ' data-preview-size="' . $size . '"><iframe src="' . $this->escapeHtml($url)
            . '" title="' . $this->escapeHtml($title) . '"'
            . ($defaultTitle ? ' ' . self::INTERNAL_PREVIEW_DEFAULT_TITLE_MARKER : '')
            . ' loading="lazy"></iframe></div>';
    }

    private function assertRawHtmlPolicy(string $markdown, string $source): void
    {
        /** @var array{character:string,length:int}|null $fence */
        $fence = null;
        $directiveLength = null;
        foreach (preg_split('/\r\n|\n|\r/u', $markdown) ?: [] as $index => $line) {
            $trimmed = ltrim($line);
            if ($fence !== null) {
                $closing = '/^(?<fence>' . preg_quote($fence['character'], '/') . '+)\s*$/';
                if (preg_match($closing, $trimmed, $match) === 1
                    && strlen($match['fence']) >= $fence['length']
                ) {
                    $fence = null;
                }

                continue;
            }
            if (preg_match('/^(?<fence>`{3,}|~{3,})/', $trimmed, $match) === 1) {
                $fence = [
                    'character' => $match['fence'][0],
                    'length' => strlen($match['fence']),
                ];

                continue;
            }
            if ($directiveLength !== null) {
                if (preg_match('/^(?<fence>:+)\s*$/', $trimmed, $match) === 1
                    && strlen($match['fence']) === $directiveLength
                ) {
                    $directiveLength = null;
                }

                continue;
            }
            if (preg_match('/^(?<fence>:{3,})\s*[A-Za-z][A-Za-z0-9_-]*(?:\s|\{|$)/', $trimmed, $match) === 1) {
                $directiveLength = strlen($match['fence']);

                continue;
            }
            $authored = $this->maskInlineCode($line);
            if (preg_match('/<\/?[A-Za-z][A-Za-z0-9-]*(?:\s|\/?>)/', $authored, $match, PREG_OFFSET_CAPTURE) === 1) {
                $column = $match[0][1] + 1;
                throw new PortableConfigurationException(
                    'MARKDOWN_RAW_HTML_FORBIDDEN',
                    "Raw HTML is forbidden at [$source:" . ($index + 1) . ":$column]. Use Markdown or the sandboxed html/example directive.",
                );
            }
        }
    }

    private function diagnosticSource(?string $sourceRoot, ?string $sourceFile): string
    {
        if ($sourceFile === null || trim($sourceFile) === '') {
            return '@markdown';
        }
        $file = str_replace('\\', '/', $sourceFile);
        if ($sourceRoot !== null && trim($sourceRoot) !== '') {
            $root = rtrim(str_replace('\\', '/', $sourceRoot), '/');
            if ($file === $root) {
                return basename($file);
            }
            if (str_starts_with($file, $root . '/')) {
                return substr($file, strlen($root) + 1);
            }
        }

        return str_starts_with($file, '/') || preg_match('/^[A-Za-z]:\//', $file) === 1
            ? basename($file)
            : ltrim($file, '/');
    }

    private function maskInlineCode(string $line): string
    {
        $masked = $line;
        $offset = 0;
        $length = strlen($line);
        while ($offset < $length && preg_match('/`+/', $line, $opening, PREG_OFFSET_CAPTURE, $offset) === 1) {
            $run = $opening[0][0];
            $start = $opening[0][1];
            $search = $start + strlen($run);
            $closing = strpos($line, $run, $search);
            while ($closing !== false
                && (($line[$closing - 1] ?? '') === '`' || ($line[$closing + strlen($run)] ?? '') === '`')
            ) {
                $closing = strpos($line, $run, $closing + 1);
            }
            if ($closing === false) {
                break;
            }
            $spanLength = $closing + strlen($run) - $start;
            $masked = substr_replace($masked, str_repeat(' ', $spanLength), $start, $spanLength);
            $offset = $closing + strlen($run);
        }

        return $masked;
    }

    private function assertEmbedPolicy(string $provider, string $consent, string $url): void
    {
        $sameOrigin = str_starts_with($url, '/') && ! str_starts_with($url, '//');
        $parts = $sameOrigin ? [] : parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        $allowedHosts = match ($provider) {
            'video' => ['youtube.com', 'www.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com', 'player.vimeo.com'],
            'map' => ['openstreetmap.org', 'www.openstreetmap.org'],
            default => [],
        };
        $allowed = match ($provider) {
            'generic' => $sameOrigin,
            'video', 'map' => $scheme === 'https' && in_array($host, $allowedHosts, true),
            'external' => $scheme === 'https' && $host !== '' && $consent === 'required',
            default => false,
        };
        if (! $allowed || ($consent === 'none' && ! $sameOrigin)) {
            throw new PortableConfigurationException(
                'MARKDOWN_EMBED_ORIGIN_FORBIDDEN',
                "Embed provider [$provider] does not allow URL [$url] with consent policy [$consent].",
            );
        }
    }

    /** @param array<string,string> $attributes */
    private function renderCode(array $attributes, ?string $sourceRoot, ?string $sourceFile, array $codeSettings = []): string
    {
        $this->assertAttributes($attributes, 'code');
        $src = trim($attributes['src'] ?? '');
        if ($src === '' || $sourceRoot === null || $sourceFile === null) {
            throw new PortableConfigurationException(
                'MARKDOWN_CODE_SOURCE_REQUIRED',
                'An external code block requires src and an authored page source context.',
            );
        }
        if (str_contains($src, "\0") || str_starts_with($src, '/') || preg_match('/\A[A-Za-z]:[\\\\\/]/D', $src) === 1) {
            throw new PortableConfigurationException('MARKDOWN_CODE_SOURCE_UNSAFE', 'An external code source path must be relative.');
        }
        $root = realpath($sourceRoot);
        $base = realpath(dirname($sourceFile));
        $path = $base === false ? false : realpath($base . DIRECTORY_SEPARATOR . $src);
        if ($root === false || $base === false || $path === false || is_link($path) || ! is_file($path)
            || ($path !== $root && ! str_starts_with($path, $root . DIRECTORY_SEPARATOR))) {
            throw new PortableConfigurationException('MARKDOWN_CODE_SOURCE_UNSAFE', "External code source [$src] is missing or outside the project root.");
        }
        $source = file_get_contents($path);
        if (! is_string($source) || strlen($source) > 1048576 || preg_match('//u', $source) !== 1) {
            throw new PortableConfigurationException('MARKDOWN_CODE_SOURCE_INVALID', "External code source [$src] is invalid or too large.");
        }
        $excerpt = (new CodeSourceExcerpt)->extract($source, $attributes);
        $lang = strtolower(trim($attributes['lang'] ?? pathinfo($path, PATHINFO_EXTENSION) ?: 'text'));
        if (preg_match('/\A[a-z0-9_+-]{1,32}\z/D', $lang) !== 1) {
            throw new PortableConfigurationException('MARKDOWN_CODE_LANGUAGE_INVALID', 'External code language is invalid.');
        }
        // The shown part renders through the same code block as a fence,
        // with the block's line options. Line numbers follow the file: a
        // region's hidden marker lines leave gaps, as in the source.
        $options = ['title' => trim($attributes['title'] ?? basename($path))];
        foreach (['highlight', 'focus', 'layout', 'numbers'] as $name) {
            if (isset($attributes[$name])) {
                $options[$name] = $attributes[$name];
            }
        }
        if (isset($options['layout'])) {
            $this->catalogueChoice($options['layout'], 'code', 'layout');
        }
        if (isset($attributes['dedent'])) {
            $this->attributeBoolean($attributes['dedent'], 'code', 'dedent');
        }
        $text = rtrim($excerpt['text']);
        $lineNumbers = ($options['numbers'] ?? 'false') === 'true' ? array_slice($excerpt['numbers'], 0, substr_count($text, "\n") + 1) : null;

        return $this->renderCodeBlock(
            ' class="language-' . $lang . '"',
            Xml::escape($text . "\n"),
            (bool) ($codeSettings['wrap'] ?? true),
            $options,
            $lineNumbers,
        );
    }

    /** @param array<string,string> $attributes */
    private function renderBacklinks(array $attributes): string
    {
        $this->assertAttributes($attributes, 'backlinks');
        $limit = (int) ($attributes['limit'] ?? '5');
        if ($limit < 1 || $limit > 50) {
            throw new PortableConfigurationException('MARKDOWN_BACKLINKS_LIMIT_INVALID', 'Backlinks limit must be between 1 and 50.');
        }

        return '<nav data-docara-block="backlinks" data-docara-backlinks data-docara-backlinks-limit="' . $limit
            . '" class="m-bottom-1" aria-label="Backlinks"></nav>';
    }

    /** @param array<string,string> $attributes */
    private function renderComponentIndex(array $attributes): string
    {
        $this->assertAttributes($attributes, 'component_index');

        return '<nav data-docara-block="component-index" data-docara-component-index'
            . ' class="m-bottom-1" aria-label="Component index"></nav>';
    }

    /** @param array<string,string> $attributes */
    private function renderAtlasIndex(array $attributes): string
    {
        $this->assertAttributes($attributes, 'atlas_index');
        $serialized = '';
        foreach (['kind', 'authoring', 'support', 'status', 'namespace', 'owner', 'origin', 'provider', 'ids'] as $name) {
            $value = trim($attributes[$name] ?? '');
            if ($value === '') {
                continue;
            }
            if (preg_match('/\A[a-z0-9_.-]+(?:,[a-z0-9_.-]+)*\z/D', $value) !== 1) {
                throw new PortableConfigurationException(
                    'MARKDOWN_ATLAS_FILTER_INVALID',
                    "Atlas filter [$name] must be a comma-separated list of safe IDs.",
                );
            }
            $serialized .= ' data-atlas-' . $name . '="' . $this->escapeHtml($value) . '"';
        }

        return '<nav data-docara-block="atlas-index" data-docara-atlas-index' . $serialized
            . ' class="m-bottom-1" aria-label="Design Atlas index"></nav>';
    }

    /** @param array<string,string> $attributes */
    private function renderSchemaReference(array $attributes): string
    {
        $this->assertAttributes($attributes, 'schema_reference');
        $schema = $this->catalogueChoice($attributes['schema'] ?? '', 'schema_reference', 'schema');
        $scope = $this->catalogueChoice($attributes['scope'] ?? '', 'schema_reference', 'scope');

        // fields=reading,search keeps the rows of those top-level fields, so
        // a long settings page can show its table in titled parts.
        $fields = trim($attributes['fields'] ?? '');
        if ($fields !== '') {
            $names = explode(',', $fields);
            $known = PortableSchemaReferenceProjector::topLevelFields(
                (new PortableSchemaReferenceProjector)->project($schema, $scope),
            );
            foreach ($names as $name) {
                if (preg_match('/^[a-z][a-z0-9_]*$/D', $name) !== 1 || ! in_array($name, $known, true)) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_SCHEMA_REFERENCE_FIELDS_INVALID',
                        "schema_reference fields [$fields] must list top-level fields of [$schema], separated by commas without spaces.",
                    );
                }
            }
        }

        return '<div data-docara-block="schema-reference" data-docara-schema-reference'
            . ' data-schema-name="' . $this->escapeHtml($schema) . '"'
            . ' data-schema-scope="' . $this->escapeHtml($scope) . '"'
            . ($fields === '' ? '' : ' data-schema-fields="' . $this->escapeHtml($fields) . '"') . '></div>';
    }

    /**
     * A component's reference from its manifests. The block leaves a marker;
     * the site build reads components/<folder>/ and writes the tables in the
     * page's language (PortableComponentReferenceHydrator).
     *
     * @param  array<string,string>  $attributes
     */
    private function renderComponentReference(array $attributes): string
    {
        $this->assertAttributes($attributes, 'component_reference');
        $component = trim($attributes['component'] ?? '');
        if (! ComponentReferenceRepository::isTag($component)) {
            throw new PortableConfigurationException(
                'MARKDOWN_COMPONENT_REFERENCE_COMPONENT_INVALID',
                "component_reference component [$component] must be a custom element tag such as sf-view-table.",
            );
        }
        $sections = trim($attributes['sections'] ?? '');
        if ($sections !== '') {
            $names = explode(',', $sections);
            foreach ($names as $name) {
                if (! in_array($name, PortableComponentReferenceHydrator::SECTIONS, true)) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID',
                        "component_reference sections [$sections] must list " . implode(', ', PortableComponentReferenceHydrator::SECTIONS)
                            . ', separated by commas without spaces.',
                    );
                }
            }
            if (count(array_unique($names)) !== count($names)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_COMPONENT_REFERENCE_SECTIONS_INVALID',
                    "component_reference sections [$sections] name a section twice.",
                );
            }
        }

        return '<div data-docara-block="component-reference" data-docara-component-reference'
            . ' data-component="' . $this->escapeHtml($component) . '"'
            . ($sections === '' ? '' : ' data-sections="' . $this->escapeHtml($sections) . '"') . '></div>';
    }

    /** @param array<string,string> $attributes */
    private function renderFigure(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'figure');
        $ratio = $this->catalogueChoice($attributes['ratio'] ?? 'auto', 'figure', 'ratio');
        $fit = $this->catalogueChoice($attributes['fit'] ?? 'cover', 'figure', 'fit');
        $content = trim((string) $rendered);
        if (preg_match('/^<p><img(?<image>[^>]*)\s*\/><\/p>(?:\s*<p>(?<caption>.*?)<\/p>)?$/su', $content, $match) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_FIGURE_IMAGE_REQUIRED',
                'A figure block must contain one Markdown image and an optional caption paragraph.',
            );
        }
        $ratioClass = $ratio === 'auto' ? '' : ' ' . $this->aspectRatioClass($ratio);

        $imageClasses = 'w-full' . ($ratio === 'auto' ? '' : ' h-full') . ' object-' . $fit;

        return '<figure data-docara-block="figure" data-fit="' . $fit . '" class="m-0 m-bottom-1 flex flex-col gap-1"><div class="overflow-hidden radius-surface'
            . $ratioClass . '"><img' . $match['image'] . ' class="' . $imageClasses . '" loading="lazy" decoding="async"></div>'
            . (isset($match['caption']) && trim($match['caption']) !== ''
                ? '<figcaption class="color-on-surface-variant">' . $match['caption'] . '</figcaption>'
                : '') . '</figure>';
    }

    /** @param array<string,string> $attributes */
    private function renderGrid(string $markdown, array $attributes): string
    {
        $this->assertAttributes($attributes, 'grid');
        $inspection = $this->inspectDirectives($markdown);
        $remainingLines = preg_split('/\r\n|\n|\r/u', $markdown);
        if (! is_array($remainingLines)) {
            throw new PortableConfigurationException('MARKDOWN_BLOCK_INPUT_INVALID', 'Grid body could not be split into lines.');
        }
        foreach ($inspection['directives'] as $directive) {
            for ($line = $directive['start_line']; $line <= $directive['end_line']; $line++) {
                $remainingLines[$line - 1] = '';
            }
        }
        if ($inspection['directives'] === []
            || array_values(array_unique(array_column($inspection['directives'], 'name'))) !== ['card']
            || trim(implode("\n", $remainingLines)) !== ''
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_GRID_CARD_REQUIRED',
                'A grid block may contain only one or more card blocks.',
            );
        }

        $html = $this->renderCompiled($markdown);

        return $this->renderGridContent($html, $attributes);
    }

    /** @param array<string,string> $attributes */
    private function renderGridContent(string $html, array $attributes): string
    {
        $this->assertAttributes($attributes, 'grid');
        $cardRoot = '<section data-docara-block="card"';
        $count = substr_count($html, $cardRoot);
        if ($count < 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_GRID_CARD_REQUIRED',
                'A grid block may contain only one or more card blocks.',
            );
        }

        $html = preg_replace_callback(
            '/<section data-docara-block="card"(?<attributes>[^>]*)>/u',
            static function (array $match): string {
                $attributes = str_replace(' m-bottom-1"', ' m-bottom-0"', (string) $match['attributes']);

                return '<section data-docara-block="card" data-docara-block-nested' . $attributes . '>';
            },
            $html,
        ) ?? $html;

        // Grid owns the spacing between composed cards. A figure keeps its
        // normal block margin elsewhere, but must not add a second gap inside
        // a card that already uses the Framework gap scale.
        $html = str_replace(
            'data-docara-block="figure" data-fit=',
            'data-docara-block="figure" data-docara-block-nested data-fit=',
            $html,
        );
        $html = preg_replace(
            '/(<figure\b[^>]*class="[^"]*)\bm-bottom-1\b/u',
            '$1m-bottom-0',
            $html,
        ) ?? $html;

        return '<section data-docara-block="grid" class="query-container m-bottom-1"><div class="'
            . $this->gridTrackClasses($attributes) . '">' . $html . '</div></section>';
    }

    /**
     * Grid tracks fold by the grid's own width (Framework container query
     * variants on the block's query container), not the window's: three
     * cards in a 610 px documentation column stay two across instead of
     * squeezing to 190 px. min=N fits as many tiles as the width holds,
     * none narrower than N rem.
     *
     * @param  array<string,string>  $attributes
     */
    private function gridTrackClasses(array $attributes): string
    {
        $gap = $this->catalogueChoice($attributes['gap'] ?? '2', 'grid', 'gap');
        if (isset($attributes['min'])) {
            if (isset($attributes['columns'])) {
                throw new PortableConfigurationException(
                    'MARKDOWN_GRID_COLUMNS_MIN_CONFLICT',
                    'A grid takes either columns or min, not both.',
                );
            }
            $fit = match ($this->catalogueChoice($attributes['min'], 'grid', 'min')) {
                '20' => 'g0',
                '24' => 'g2',
                '32' => 'g6',
            };

            return 'grid grid-col-fit-' . $fit . ' gap-' . $gap;
        }
        $columns = (int) $this->catalogueChoice($attributes['columns'] ?? '3', 'grid', 'columns');

        return 'grid grid-col-1'
            . ($columns >= 2 ? ' cq-md:grid-col-2' : '')
            . ($columns >= 3 ? ' cq-lg:grid-col-' . $columns : '')
            . ' gap-' . $gap;
    }

    /** @param array<string,string> $attributes */
    private function renderMedia(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'media');
        $side = $this->catalogueChoice($attributes['side'] ?? 'right', 'media', 'side');
        $ratio = $this->catalogueChoice($attributes['ratio'] ?? '16/9', 'media', 'ratio');
        $content = trim((string) $rendered);
        $image = '';
        $content = preg_replace_callback(
            '/<p><img(?<attributes>[^>]*)\s*\/><\/p>/u',
            function (array $match) use (&$image, $ratio): string {
                $image = '<div class="' . $this->aspectRatioClass($ratio) . ' overflow-hidden radius-surface">'
                    . '<img' . rtrim((string) $match['attributes']) . ' loading="lazy" decoding="async"></div>';

                return '';
            },
            $content,
            1,
        ) ?? $content;
        if ($image === '' || trim($content) === '') {
            throw new PortableConfigurationException(
                'MARKDOWN_MEDIA_CONTENT_REQUIRED',
                'A media block requires one image and visible Markdown content.',
            );
        }
        $text = '<div class="min-w-0 flex flex-col gap-1">' . $content . '</div>';

        return '<section data-docara-block="media" data-side="' . $side
            . '" class="grid grid-col-1 lg:grid-col-2 gap-3 items-cross-center m-bottom-1">'
            . ($side === 'left' ? $image . $text : $text . $image) . '</section>';
    }

    /** @param array<string,string> $attributes */
    private function renderTree(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'tree');
        $interactive = $this->attributeBoolean($attributes['interactive'] ?? 'true', 'tree', 'interactive');
        $root = $rendered->getDocument()->firstChild();
        if (! $root instanceof ListBlock
            || $root->getListData()->type !== ListBlock::TYPE_BULLET
            || $root->next() !== null
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_TREE_LIST_REQUIRED',
                'A tree block must contain one nested unordered Markdown list.',
            );
        }
        $list = trim((string) $rendered);
        $list = preg_replace('~^<ul>|</ul>$~u', '', $list) ?? $list;

        if (! $interactive) {
            // A static tree is the Framework's static tree (owner decisions
            // C102 (5) and C109): a nested list with nothing to press, a type
            // icon before each name, and a level stepping by that icon and
            // the row gap, so a child's icon stands under its parent's name.
            return '<div data-docara-block="tree" data-interactive="false" class="sf-tree sf-tree--static flex flex-col m-bottom-1">'
                . '<ul class="sf-tree-group" role="list">' . $this->staticTreeItems($list) . '</ul></div>';
        }

        // The interactive block is the Framework tree: branches open by
        // default, with the folder toggle the Framework tree script turns
        // into a keyboard tree.
        return '<div data-docara-block="tree" data-interactive="true" class="sf-tree flex flex-col m-bottom-1">'
            . $this->treeItems($list) . '</div>';
    }

    /** Turns the items of one rendered Markdown list into static tree rows. */
    private function staticTreeItems(string $list): string
    {
        $html = '';
        foreach ($this->topLevelListItems($list) as $item) {
            $nested = strpos($item, '<ul>');
            $label = trim($nested === false ? $item : substr($item, 0, $nested));
            $label = preg_replace('~^<p>(.*)</p>$~su', '$1', $label) ?? $label;
            // A branch is an open folder; a leaf is the Framework's generic
            // file icon until the Framework ships its file type map.
            $html .= '<li class="sf-tree-item flex flex-col' . ($nested === false ? '' : ' open') . '">'
                . '<div class="sf-tree-item-container flex">'
                . '<i class="sf-icon sf-tree-node-icon" aria-hidden="true">' . ($nested === false ? 'draft' : 'folder_open') . '</i>'
                . '<span class="sf-tree-item-name">' . $label . '</span></div>';
            if ($nested !== false) {
                $children = substr($item, $nested + 4, (int) strrpos($item, '</ul>') - $nested - 4);
                $html .= '<ul class="sf-tree-group" role="list">' . $this->staticTreeItems($children) . '</ul>';
            }
            $html .= '</li>';
        }

        return $html;
    }

    /** Turns the items of one rendered Markdown list into Framework tree items. */
    private function treeItems(string $list): string
    {
        $html = '';
        foreach ($this->topLevelListItems($list) as $item) {
            $nested = strpos($item, '<ul>');
            $label = trim($nested === false ? $item : substr($item, 0, $nested));
            $label = preg_replace('~^<p>(.*)</p>$~su', '$1', $label) ?? $label;
            $name = '<span class="sf-tree-item-name">' . $label . '</span>';
            if ($nested === false) {
                $html .= '<div class="sf-tree-item"><div class="sf-tree-item-container flex items-cross-center">'
                    . '<span class="sf-tree-toggle-spacer" aria-hidden="true"></span>' . $name . '</div></div>';

                continue;
            }
            $children = substr($item, $nested + 4, (int) strrpos($item, '</ul>') - $nested - 4);
            $toggle = '<button type="button" class="sf-icon-button sf-icon-button--ghost sf-icon-button--size-1/3" tabindex="-1" aria-hidden="true"><i class="sf-icon" aria-hidden="true">folder_open</i></button>';
            $html .= '<div class="sf-tree-item open"><div class="sf-tree-item-container flex items-cross-center">'
                . $toggle . $name . '</div><div class="sf-tree-group">'
                . $this->treeItems($children) . '</div></div>';
        }

        return $html;
    }

    /** @return list<string> the inner HTML of each top-level <li> in a rendered list */
    private function topLevelListItems(string $list): array
    {
        preg_match_all('~<li>|</li>~u', $list, $tags, PREG_OFFSET_CAPTURE);
        $items = [];
        $depth = 0;
        $start = 0;
        foreach ($tags[0] as [$tag, $offset]) {
            if ($tag === '<li>') {
                if ($depth++ === 0) {
                    $start = $offset + 4;
                }
            } elseif (--$depth === 0) {
                $items[] = substr($list, $start, $offset - $start);
            }
        }

        return $items;
    }

    /** @param array<string,string> $attributes */
    private function renderAlert(
        RenderedContentInterface $rendered,
        array $attributes,
        ?string $sourceFile,
    ): string {
        $this->assertAttributes($attributes, 'alert');
        $type = $this->catalogueChoice($attributes['type'] ?? 'info', 'alert', 'type');
        $variant = $this->catalogueChoice($attributes['variant'] ?? 'default', 'alert', 'variant');
        $nodes = iterator_to_array($rendered->getDocument()->children());
        $heading = $nodes[0] ?? null;
        if (! $heading instanceof Heading || ! in_array($heading->getLevel(), [2, 3, 4, 5], true)) {
            // No heading: a short notice in one line, the former banner.
            $content = trim((string) $rendered);
            if (! $this->containsVisibleText(strip_tags($content))) {
                throw new PortableConfigurationException(
                    'MARKDOWN_ALERT_CONTENT_REQUIRED',
                    'An alert block requires visible content.',
                );
            }

            return $this->noticeMarkup('alert', $type, $variant, $content);
        }
        $title = $this->inlineVisibleText($heading);
        if (! $this->containsVisibleText($title) || count($nodes) < 2) {
            throw new PortableConfigurationException(
                'MARKDOWN_ALERT_CONTENT_REQUIRED',
                'An alert block requires a visible title and supporting content.',
            );
        }
        $content = trim((string) $rendered);
        $content = preg_replace('/^<h[2-5][^>]*>.*?<\/h[2-5]>\s*/su', '', $content, 1) ?? $content;
        $location = new SourceLocation($sourceFile ?? '@markdown', 1, 1, 1);
        $alias = 'alert';

        return $this->components->renderComponentContract(
            new ComponentBlockNode(
                $alias,
                (new ComponentAliasRegistry)->resolve($alias, $location),
                ['type' => $type, 'variant' => $variant],
                ':::alert',
                $title . "\n\n" . strip_tags($content),
                $location,
                [
                    new SourceNode('heading', $title, $location, ['level' => $heading->getLevel(), 'text' => $title]),
                    new SourceNode('paragraph', strip_tags($content), $location, ['text' => strip_tags($content)]),
                ],
            ),
            '<h' . $heading->getLevel() . '>' . $this->escapeHtml($title) . '</h' . $heading->getLevel() . '>' . $content,
        )->html;
    }

    /** @param array<string,string> $attributes */
    private function renderTabs(string $rendered, array $attributes = []): string
    {
        $this->assertAttributes($attributes, 'tabs');
        $html = trim($rendered);
        if (preg_match_all('/<h3[^>]*>(?<label>.*?)<\/h3>\s*(?<content>.*?)(?=<h3\b|\z)/su', $html, $matches, PREG_SET_ORDER) < 2) {
            throw new PortableConfigurationException(
                'MARKDOWN_TABS_ITEMS_REQUIRED',
                'A tabs block requires at least two level-three headings with content.',
            );
        }
        $sync = trim($attributes['sync'] ?? '');
        if ($sync !== '' && preg_match('/\A[a-z][a-z0-9-]{0,31}\z/D', $sync) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID',
                "Markdown component [tabs] has invalid [sync] value [$sync].",
            );
        }
        // variant is the Framework tabs style: underline (the default) or
        // pills, the rounded switch a landing page uses above its examples.
        $variant = $this->catalogueChoice(trim($attributes['variant'] ?? 'underline'), 'tabs', 'variant');
        $wanted = trim($attributes['default'] ?? '');
        $id = 'docara-tabs-' . substr(hash('sha256', $html), 0, 12);
        $items = [];
        foreach ($matches as $index => $match) {
            $label = trim(strip_tags((string) $match['label']));
            $content = trim((string) $match['content']);
            if ($label === '' || $content === '') {
                throw new PortableConfigurationException('MARKDOWN_TABS_ITEM_INVALID', 'Every tab requires a label and visible content.');
            }
            // The name is the panel's data-entry, so two tabs of one label
            // keep apart: the second is <name>-2.
            $key = self::tabKey($label, $index);
            $taken = array_column($items, 'key');
            for ($suffix = 2, $base = $key; in_array($key, $taken, true); $suffix++) {
                $key = $base . '-' . $suffix;
            }
            $items[] = ['label' => $label, 'content' => $content, 'key' => $key];
        }
        $selectedIndex = 0;
        if ($wanted !== '') {
            $keys = array_column($items, 'key');
            $labels = array_column($items, 'label');
            $found = array_search(self::tabKey($wanted, 0), $keys, true);
            $found = $found === false ? array_search($wanted, $labels, true) : $found;
            if ($found === false) {
                throw new PortableConfigurationException(
                    'MARKDOWN_TABS_DEFAULT_NOT_FOUND',
                    "A tabs block has no tab [$wanted] for its [default]; the tabs are [" . implode(', ', $keys) . '].',
                );
            }
            $selectedIndex = (int) $found;
        }
        // The block is the Framework Smart tabs (sf-tabs): the items setting
        // names the tabs, and each tab's panel is a direct child
        // <div role="tabpanel" data-entry="<item id>"> of the host, the route
        // its manifest gives a Markdown renderer (slots.panels). The item id is
        // the tab's own name, the one `default` and `sync` use. sf-tabs draws
        // the tab row, moves the panels into its panel row, writes their ids,
        // hidden and aria-labelledby, and handles the keyboard; the host's id
        // is the root of those ids. active-index is the tab open at load.
        //
        // Every panel is printed without hidden, and each starts with its
        // label, so a page read without scripts shows every tab under its
        // name. With scripts, the shell sheet shows only the open panel
        // (data-docara-tabs-open) and no labels until sf-tabs is defined.
        // With a sync name the shell script keeps every block of that name on
        // one tab and remembers the reader's choice.
        $list = [];
        $panels = '';
        foreach ($items as $index => $item) {
            $label = html_entity_decode($item['label'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $list[] = ['id' => $item['key'], 'label' => $label];
            $panels .= '<div role="tabpanel" data-entry="' . $this->escapeHtml($item['key']) . '"'
                . ($index === $selectedIndex ? ' data-docara-tabs-open' : '') . '>'
                . '<p data-docara-tabs-label class="docara-tabs__label bold">' . $this->escapeHtml($label) . '</p>'
                . $item['content'] . '</div>';
        }
        $itemsJson = json_encode($list, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // The sf-tabs host is display: contents once defined, so the block's
        // space below sits on a wrapper.
        return '<div data-docara-block="tabs" class="m-bottom-1"><sf-tabs id="' . $id . '"'
            . ($sync === '' ? '' : ' data-docara-tabs-sync="' . $this->escapeHtml($sync) . '"')
            . ' type="' . $variant . '" items="' . $this->escapeHtml($itemsJson) . '" active-index="' . $selectedIndex . '">'
            . $panels . '</sf-tabs></div>';
    }

    /**
     * A tab's own name, used by `default` and by the synced choice: the label
     * in lower case with every run of other characters as one hyphen. A label
     * that keeps no letters or digits of its own (an icon, say) falls back to
     * its place in the block.
     */
    private static function tabKey(string $label, int $index): string
    {
        $key = trim((string) preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($label, 'UTF-8')), '-');

        return $key === '' ? 'tab-' . ($index + 1) : $key;
    }

    /** @param array<string,string> $attributes */
    private function renderBanner(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'banner');
        $type = $this->catalogueChoice($attributes['type'] ?? 'info', 'banner', 'type');
        $content = trim((string) $rendered);
        if ($content === '') {
            throw new PortableConfigurationException('MARKDOWN_BANNER_CONTENT_REQUIRED', 'A banner requires visible Markdown content.');
        }

        return $this->noticeMarkup('banner', $type, 'flat', $content);
    }

    /**
     * A one-line notice: an alert without a heading, or the former banner
     * (deprecated in favour of an alert without a heading; it renders the same).
     */
    private function noticeMarkup(string $block, string $type, string $variant, string $content): string
    {
        $icon = match ($type) {
            'success' => 'check_circle', 'warning' => 'warning', 'danger' => 'error', 'clear' => 'notifications', default => 'info',
        };
        $role = $block === 'alert' && $type === 'danger' ? 'alert' : 'status';

        return '<aside data-docara-block="' . $block . '" role="' . $role . '" class="sf-alert sf-alert--' . $type
            . ' sf-alert--' . $variant . ' flex items-cross-start m-bottom-1"><sf-icon icon="' . $icon . '" aria-hidden="true"></sf-icon>'
            . '<div class="sf-alert-wrap flex-1"><div class="sf-alert-content">' . $content . '</div></div></aside>';
    }

    /** @param array<string,string> $attributes */
    private function renderDiagram(string $markdown, array $attributes): string
    {
        $this->assertAttributes($attributes, 'diagram');
        $engine = $this->catalogueChoice($attributes['engine'] ?? 'mermaid', 'diagram', 'engine');
        $defaultLabel = ! isset($attributes['title']);
        $title = trim($attributes['title'] ?? self::DEFAULT_LABELS['diagram']);
        $source = trim($markdown);
        if ($source === '') {
            throw new PortableConfigurationException('MARKDOWN_DIAGRAM_SOURCE_REQUIRED', 'A diagram requires a declarative source.');
        }
        // The block is already the diagram: a fence inside it reaches the
        // browser as text, and Mermaid draws a syntax error instead of a picture.
        if (preg_match('/\A(`{3,}|~{3,})/', $source) === 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_DIAGRAM_SOURCE_FENCED',
                'A diagram takes its Mermaid source directly; remove the ``` fence inside :::diagram.',
            );
        }
        // A screen reader meets the drawing as one image. Its name is the
        // caption, which says what the picture is; `label` replaces that name
        // with the author's own text alternative, which can say what the
        // picture shows. The default caption still carries the marker, so the
        // site build writes it in the page's language.
        $alternative = trim($attributes['label'] ?? '');
        if ($alternative === '' && isset($attributes['label'])) {
            throw new PortableConfigurationException(
                'MARKDOWN_DIAGRAM_LABEL_EMPTY',
                'A diagram [label] is the text alternative a screen reader reads; it cannot be empty.',
            );
        }

        return '<figure data-docara-block="diagram"' . ($defaultLabel ? ' ' . self::DEFAULT_LABEL_MARKER . '="diagram"' : '') . ' data-engine="' . $engine . '" class="border border-outline-variant radius-surface overflow-hidden m-0 m-bottom-1">'
            . '<figcaption class="bg-surface-container p-x-2 p-y-1/3 bold">' . $this->escapeHtml($title) . '</figcaption>'
            . '<div class="mermaid p-2 overflow-auto" data-docara-diagram-source role="img" aria-label="'
            . $this->escapeHtml($alternative === '' ? $title : $alternative) . '">'
            . $this->escapeHtml($source) . '</div></figure>';
    }

    /** @param array<string,string> $attributes */
    private function renderMath(string $markdown, array $attributes): string
    {
        $this->assertAttributes($attributes, 'math');
        $display = $this->catalogueChoice($attributes['display'] ?? 'block', 'math', 'display');
        $defaultLabel = ! isset($attributes['label']);
        $label = trim($attributes['label'] ?? self::DEFAULT_LABELS['math']);
        $source = trim($markdown);
        if ($source === '') {
            throw new PortableConfigurationException('MARKDOWN_MATH_SOURCE_REQUIRED', 'A math block requires TeX source.');
        }
        $tag = $display === 'inline' ? 'span' : 'div';

        return '<' . $tag . ' data-docara-block="math"' . ($defaultLabel ? ' ' . self::DEFAULT_LABEL_MARKER . '="math"' : '') . ' data-display="' . $display . '" data-docara-math-source role="math" aria-label="'
            . $this->escapeHtml($label) . '" class="mono ' . ($display === 'block' ? 'p-2 bg-surface-container radius-surface m-bottom-1 overflow-auto' : '')
            . '">' . $this->escapeHtml($source) . '</' . $tag . '>';
    }

    private function renderHtml(string $markdown): string
    {
        $source = trim($markdown);
        if (preg_match('/^```html\h*\n(?<source>.*?)\n```$/su', $source, $match) !== 1) {
            throw new PortableConfigurationException('MARKDOWN_HTML_FENCE_REQUIRED', 'An html block requires exactly one fenced HTML source.');
        }
        $document = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head><body>'
            . $match['source'] . '</body></html>';

        return '<iframe data-docara-block="html" ' . self::DEFAULT_LABEL_MARKER . '="html" title="' . self::DEFAULT_LABELS['html'] . '" class="w-full border border-outline-variant radius-surface bg-surface-page m-bottom-1" sandbox loading="lazy" data-docara-srcdoc="'
            . $this->escapeHtml($document) . '"></iframe>';
    }

    /**
     * The accepted names are the component's catalogue parameters
     * (resources/component-catalog), so the renderer cannot drift from what
     * the catalogue and the docs promise.
     *
     * @param  array<string,string>  $attributes
     */
    private function assertAttributes(array $attributes, string $component): void
    {
        $unknown = array_values(array_diff(array_keys($attributes), $this->parameters->names($component)));
        if ($unknown !== []) {
            throw new PortableConfigurationException(
                'MARKDOWN_COMPONENT_ATTRIBUTE_UNKNOWN',
                "Markdown component [$component] does not support attribute [{$unknown[0]}].",
            );
        }
    }

    private function catalogueChoice(string $value, string $component, string $attribute): string
    {
        $allowed = $this->parameters->values($component, $attribute)
            ?? throw new \LogicException("Catalogue parameter [$component.$attribute] declares no values.");

        return $this->attributeOneOf($value, $allowed, $component, $attribute);
    }

    /** @param list<string> $allowed */
    private function attributeOneOf(string $value, array $allowed, string $component, string $attribute): string
    {
        if (! in_array($value, $allowed, true)) {
            throw new PortableConfigurationException(
                'MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID',
                "Markdown component [$component] has invalid [$attribute] value [$value].",
            );
        }

        return $value;
    }

    private function attributeBoolean(string $value, string $component, string $attribute): bool
    {
        return match ($value) {
            'true' => true,
            'false' => false,
            default => throw new PortableConfigurationException(
                'MARKDOWN_COMPONENT_ATTRIBUTE_VALUE_INVALID',
                "Markdown component [$component] has invalid [$attribute] value [$value].",
            ),
        };
    }

    private function escapeHtml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    /** @param array<string,string> $attributes */
    private function renderCard(string $rendered, array $attributes): string
    {
        return $this->renderCardContent($rendered, $attributes);
    }

    /** @param array<string,string> $attributes */
    private function renderCardContent(string $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'card');
        $variant = $this->catalogueChoice($attributes['variant'] ?? 'default', 'card', 'variant');

        $rendered = (string) $rendered;

        return $this->cardOpening($variant, $this->cardHeadingIsOneLink($rendered))
            . $rendered . '</section>';
    }

    /**
     * A card whose first heading is exactly one link is a link card: the shell
     * lets the whole card open that link. Nothing new to write: the author
     * makes the heading a link, as before.
     */
    private function cardHeadingIsOneLink(string $html): bool
    {
        if (preg_match('/<h([2-6])\b[^>]*>(?<inner>.*?)<\/h\1>/su', $html, $heading) !== 1) {
            return false;
        }

        return preg_match('/\A\s*<a\s[^>]*\bhref="[^"]+"[^>]*>(?:(?!<\/?a\b).)*<\/a>\s*\z/su', $heading['inner']) === 1;
    }

    private function cardOpening(string $variant, bool $link = false): string
    {
        $classes = $variant === 'plain'
            ? 'flex flex-col gap-1 m-bottom-1'
            : 'bg-surface-page border border-outline-variant radius-surface p-3 flex flex-col gap-1 m-bottom-1';

        return '<section data-docara-block="card" data-docara-card-variant="' . $variant
            . '"' . ($link ? ' data-docara-card-link' : '') . ' class="' . $classes . '">';
    }

    private function renderCta(RenderedContentInterface $rendered): string
    {
        $paragraph = $rendered->getDocument()->firstChild();
        $link = $paragraph?->firstChild();
        if (! $paragraph instanceof Paragraph
            || $paragraph->next() !== null
            || ! $link instanceof Link
            || $link->next() !== null
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_CTA_LINK_REQUIRED',
                'A CTA block must contain exactly one Markdown link.',
            );
        }
        if (preg_match(RegexHelper::REGEX_UNSAFE_PROTOCOL, $link->getUrl()) === 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_CTA_LINK_UNSAFE',
                'A CTA block cannot use an unsafe link protocol.',
            );
        }

        $label = '';
        $walker = $link->walker();
        while (($event = $walker->next()) !== null) {
            if (! $event->isEntering()) {
                continue;
            }
            $node = $event->getNode();
            if (! $node instanceof Link
                && ! $node instanceof Text
                && ! $node instanceof Emphasis
                && ! $node instanceof Strong
                && ! $node instanceof Newline
                && ! $node instanceof Strikethrough
            ) {
                throw new PortableConfigurationException(
                    'MARKDOWN_CTA_LINK_REQUIRED',
                    'A CTA block link may contain only bounded textual Markdown.',
                );
            }
            if ($node instanceof Text) {
                $label .= $node->getLiteral();
            }
        }
        if (! $this->containsVisibleText($label)) {
            throw new PortableConfigurationException(
                'MARKDOWN_CTA_LINK_REQUIRED',
                'A CTA block link must have an accessible text label.',
            );
        }

        $content = trim((string) $rendered);
        if (preg_match('/^<p><a(?<attributes>[^>]*)>(?<label>.*)<\/a><\/p>$/su', $content, $match) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_CTA_LINK_REQUIRED',
                'A CTA block could not be represented as one native link.',
            );
        }

        return '<a data-docara-block="cta" class="docara-cta-link sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-cross-center content-main-center decoration-none w-full sm:w-auto sm:self-cross-start m-bottom-1"'
            . $match['attributes'] . '><span class="sf-button-text-container">'
            . $match['label'] . '</span></a>';
    }

    /** @param list<string> $iconPlaceholders placeholders of the :icon[] inline components on the page */
    private function renderFeatures(RenderedContentInterface $rendered, array $iconPlaceholders = []): string
    {
        $root = $rendered->getDocument()->firstChild();
        $listCount = 0;
        $walker = $rendered->getDocument()->walker();
        while (($event = $walker->next()) !== null) {
            if ($event->isEntering() && $event->getNode() instanceof ListBlock) {
                $listCount++;
            }
        }
        if (! $root instanceof ListBlock
            || $root->getListData()->type !== ListBlock::TYPE_BULLET
            || $root->next() !== null
            || $listCount !== 1
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_FEATURES_UNORDERED_LIST_REQUIRED',
                'A features block must contain one flat unordered Markdown list.',
            );
        }

        $items = iterator_to_array($root->children());
        if (count($items) < 2 || count($items) > 6) {
            throw new PortableConfigurationException(
                'MARKDOWN_FEATURES_ITEM_COUNT_INVALID',
                'A features block must contain between two and six list items.',
            );
        }

        $leadingTitles = [];
        foreach ($items as $item) {
            if (! $item instanceof ListItem) {
                throw new PortableConfigurationException(
                    'MARKDOWN_FEATURES_ITEM_CONTENT_INVALID',
                    'Every features block item must contain one plain Markdown paragraph.',
                );
            }
            $paragraph = $item->firstChild();
            if (! $paragraph instanceof Paragraph || $paragraph->next() !== null) {
                throw new PortableConfigurationException(
                    'MARKDOWN_FEATURES_ITEM_CONTENT_INVALID',
                    'Every features block item must contain one plain Markdown paragraph.',
                );
            }

            $text = '';
            $itemWalker = $paragraph->walker();
            while (($event = $itemWalker->next()) !== null) {
                if (! $event->isEntering()) {
                    continue;
                }
                $node = $event->getNode();
                if (! $node instanceof Paragraph
                    && ! $node instanceof Text
                    && ! $node instanceof Code
                    && ! $node instanceof Emphasis
                    && ! $node instanceof Strong
                    && ! $node instanceof Link
                    && ! $node instanceof Image
                    && ! $node instanceof Newline
                    && ! $node instanceof Strikethrough
                ) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_FEATURES_ITEM_CONTENT_INVALID',
                        'A features block item contains unsupported Markdown content.',
                    );
                }
                if ($node instanceof Text || $node instanceof Code) {
                    $text .= $node->getLiteral();
                }
            }
            $imageCount = 0;
            $firstInline = $paragraph->firstChild();
            $itemWalker = $paragraph->walker();
            while (($event = $itemWalker->next()) !== null) {
                if (! $event->isEntering() || ! $event->getNode() instanceof Image) {
                    continue;
                }
                $image = $event->getNode();
                $this->assertSafeUrl($image->getUrl(), 'MARKDOWN_FEATURES_IMAGE_UNSAFE');
                $imageCount++;
            }
            if ($imageCount > 1 || ($imageCount === 1 && ! $firstInline instanceof Image)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_FEATURES_ITEM_CONTENT_INVALID',
                    'A features item may start with at most one image.',
                );
            }
            if ($imageCount === 1 && $firstInline instanceof Image && $firstInline->next() === null) {
                throw new PortableConfigurationException(
                    'MARKDOWN_FEATURES_ITEM_CONTENT_INVALID',
                    'A features image must be followed by visible item text.',
                );
            }
            if (! $this->containsVisibleText($text)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_FEATURES_ITEM_TEXT_REQUIRED',
                    'Every features block item must contain visible text.',
                );
            }
            $leading = $firstInline instanceof Image ? $firstInline->next() : $firstInline;
            if (! $firstInline instanceof Image
                && $leading instanceof Text
                && in_array(trim($leading->getLiteral()), $iconPlaceholders, true)
            ) {
                $leading = $leading->next();
            }
            while ($leading instanceof Text && trim($leading->getLiteral()) === '') {
                $leading = $leading->next();
            }
            $leadingTitles[] = $leading instanceof Strong;
        }

        $itemCount = count($items);
        $gridClasses = $itemCount === 4
            ? 'grid grid-col-1 md:grid-col-2 lg:grid-col-4 gap-2'
            : 'grid grid-col-1 lg:grid-col-3 gap-2';
        $content = trim((string) $rendered);
        $content = preg_replace(
            '/^<ul>/',
            '<ul data-docara-block="features" class="' . $gridClasses . ' list-none m-0 m-bottom-1 p-0">',
            $content,
            1,
        ) ?? $content;
        $content = preg_replace(
            '/<img(?<attributes>[^>]*)\s*\/?>/u',
            '<img data-docara-media="feature-icon" loading="lazy" decoding="async"$1>',
            $content,
        ) ?? $content;

        // The card stacks its icon, title and text in a flex column. A tight
        // list item holds its inlines directly, so every inline element
        // (code, a link, emphasis) would become a separate flex row: the text
        // after the optional icon and leading bold title is kept in one span.
        $index = 0;

        return preg_replace_callback(
            '/<li>(?<body>.*?)<\/li>/su',
            function (array $match) use (&$index, $leadingTitles, $iconPlaceholders): string {
                $hasTitle = $leadingTitles[$index++] ?? false;

                return '<li class="bg-surface-page border border-outline-variant radius-surface p-3 flex min-w-0 max-w-none flex-col gap-1">'
                    . $this->featureCardBody($match['body'], $hasTitle, $iconPlaceholders) . '</li>';
            },
            $content,
        ) ?? $content;
    }

    /** @param list<string> $iconPlaceholders */
    private function featureCardBody(string $body, bool $hasTitle, array $iconPlaceholders = []): string
    {
        $icon = '';
        if (preg_match('/^(?<icon><img data-docara-media="feature-icon"[^>]*>)\s*/u', $body, $match) === 1) {
            $icon = $match['icon'];
            $body = substr($body, strlen($match[0]));
        } elseif (preg_match('/^(?<icon>DOCARA_INLINE_[A-Z0-9]+)\s*/u', $body, $match) === 1
            && in_array($match['icon'], $iconPlaceholders, true)
        ) {
            // A leading :icon[] is the card's icon, a flex row of its own like
            // an image; the placeholder becomes the icon after the block renders.
            $icon = $match['icon'];
            $body = substr($body, strlen($match[0]));
        }
        $title = '';
        if ($hasTitle && preg_match('/^(?<title><strong>(?:(?!<strong>).)*?<\/strong>)\s*/su', $body, $match) === 1) {
            $title = $match['title'];
            // "**Title**. Text" and "**Title** — text" read as one sentence in
            // Markdown; once the title is its own line, the joining mark goes.
            $body = (string) preg_replace('/\A[.:;,—–]\s*/u', '', substr($body, strlen($match[0])));
        }
        $body = trim($body);

        return $icon . $title . ($body === '' ? '' : '<span class="min-w-0">' . $body . '</span>');
    }

    /** @param array<string,string> $attributes */
    private function renderHero(
        RenderedContentInterface $rendered,
        array $attributes,
        string $markdown,
        ?string $sourceRoot,
        ?string $sourceFile,
        int $sourceLine,
    ): string {
        $backgroundAttributes = ['background_fit', 'background_x', 'background_y', 'overlay', 'overlay_strength'];
        $this->assertAttributes($attributes, 'hero');
        $effect = $this->heroEffect($attributes);
        $variant = $this->catalogueChoice($attributes['layout'] ?? 'split', 'hero', 'layout');
        $padding = $this->catalogueChoice($attributes['padding'] ?? ($variant === 'compact' ? 'lg' : 'xl'), 'hero', 'padding');
        $mediaMode = $this->catalogueChoice($attributes['media'] ?? 'auto', 'hero', 'media');
        if ($mediaMode !== 'background' && array_intersect(array_keys($attributes), $backgroundAttributes) !== []) {
            throw new PortableConfigurationException('MARKDOWN_HERO_BACKGROUND_MODE_REQUIRED', 'Hero background props require media=background.');
        }
        if ($mediaMode === 'side' && $variant !== 'split') {
            throw new PortableConfigurationException('MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE', 'Hero media=side requires layout=split.');
        }
        // A stage hero is a live scene the size of most of the window, with the
        // text over it: the effect is the scene, so it needs one and takes no
        // image of its own.
        if ($variant === 'stage' && $effect === '') {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_REQUIRED',
                'Hero layout=stage draws its effect as the scene; add effect.',
            );
        }
        if ($variant === 'stage' && ! in_array($mediaMode, ['auto', 'none'], true)) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE',
                "Hero layout=stage draws its effect as the scene and takes no media=$mediaMode.",
            );
        }
        if ($effect !== '' && $mediaMode === 'background') {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_MEDIA_CONFLICT',
                'A hero draws either a background effect or a background image; remove effect or media=background.',
            );
        }
        $nodes = iterator_to_array($rendered->getDocument()->children());
        $heading = $nodes[0] ?? null;
        if (! $heading instanceof Heading || $heading->getLevel() !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_H1_REQUIRED',
                'A hero block must start with one level-one Markdown heading.',
            );
        }

        $headingText = $this->inlineVisibleText($heading);
        if (! $this->containsVisibleText($headingText)) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_H1_REQUIRED',
                'A hero block heading must contain visible text.',
            );
        }

        $descriptionCount = 0;
        $actionCount = 0;
        $imageCount = 0;
        $imageUrl = '';
        $imageAlt = '';
        $phase = 'description';
        foreach (array_slice($nodes, 1) as $index => $node) {
            if (! $node instanceof Paragraph) {
                throw new PortableConfigurationException(
                    'MARKDOWN_HERO_STRUCTURE_INVALID',
                    'A hero block may contain only a heading and bounded Markdown paragraphs.',
                );
            }

            $first = $node->firstChild();
            if ($first instanceof Image && $first->next() === null) {
                if ($imageCount > 0) {
                    throw $this->locatedHeroImageError(
                        'MARKDOWN_HERO_MEDIA_IMAGE_COUNT_INVALID',
                        'A Hero accepts at most one Markdown image.',
                        $markdown,
                        $sourceRoot,
                        $sourceFile,
                        $sourceLine,
                    );
                }
                if ($index !== count($nodes) - 2) {
                    throw $this->locatedHeroImageError(
                        'MARKDOWN_HERO_STRUCTURE_INVALID',
                        'A hero block may end with at most one image.',
                        $markdown,
                        $sourceRoot,
                        $sourceFile,
                        $sourceLine,
                    );
                }
                try {
                    $this->assertSafeUrl($first->getUrl(), 'MARKDOWN_HERO_IMAGE_UNSAFE');
                } catch (PortableConfigurationException $exception) {
                    throw $this->locatedHeroException(
                        $exception,
                        $sourceRoot,
                        $sourceFile,
                        $this->heroImageLine($markdown, $sourceLine),
                        '/document/hero/image',
                    );
                }
                $imageCount++;
                $imageUrl = $first->getUrl();
                $imageAlt = trim($this->inlineVisibleText($first));
                $phase = 'image';

                continue;
            }

            if ($first instanceof Link && $first->next() === null) {
                if ($phase === 'image' || $actionCount > 1) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_HERO_STRUCTURE_INVALID',
                        'A hero action must appear after the description and before the optional image.',
                    );
                }
                $this->assertSafeUrl($first->getUrl(), 'MARKDOWN_HERO_LINK_UNSAFE');
                if (! $this->containsVisibleText($this->inlineVisibleText($first))) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_HERO_LINK_REQUIRED',
                        'A hero action must have an accessible text label.',
                    );
                }
                $actionCount++;
                $phase = 'action';

                continue;
            }

            if ($phase !== 'description' || ! $this->paragraphHasBoundedInlineContent($node)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_HERO_STRUCTURE_INVALID',
                    'Hero description paragraphs must precede the action and use bounded inline Markdown.',
                );
            }
            $descriptionCount++;
        }

        if ($descriptionCount < 1 || $descriptionCount > 2) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_DESCRIPTION_REQUIRED',
                'A hero block must contain one or two description paragraphs.',
            );
        }

        if (in_array($mediaMode, ['side', 'background'], true) && $imageCount !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_MEDIA_IMAGE_REQUIRED',
                "Hero media=$mediaMode requires exactly one Markdown image.",
            );
        }
        if ($variant === 'stage' && $imageCount !== 0) {
            throw $this->locatedHeroImageError(
                'MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN',
                'Hero layout=stage draws its effect as the scene and takes no image.',
                $markdown,
                $sourceRoot,
                $sourceFile,
                $sourceLine,
            );
        }
        if ($mediaMode === 'none' && $imageCount !== 0) {
            throw $this->locatedHeroImageError(
                'MARKDOWN_HERO_MEDIA_IMAGE_FORBIDDEN',
                'Hero media=none forbids an authored image.',
                $markdown,
                $sourceRoot,
                $sourceFile,
                $sourceLine,
            );
        }
        if ($mediaMode === 'side' && ! $this->containsVisibleText($imageAlt)) {
            throw $this->locatedHeroImageError(
                'MARKDOWN_HERO_SIDE_ALT_REQUIRED',
                'Hero media=side requires meaningful image alternative text.',
                $markdown,
                $sourceRoot,
                $sourceFile,
                $sourceLine,
            );
        }
        if ($mediaMode === 'background' && $this->containsVisibleText($imageAlt)) {
            throw $this->locatedHeroImageError(
                'MARKDOWN_HERO_BACKGROUND_ALT_FORBIDDEN',
                'Hero media=background requires an empty Markdown image alt.',
                $markdown,
                $sourceRoot,
                $sourceFile,
                $sourceLine,
            );
        }

        $backgroundUrl = '';
        $sideImageUrl = '';
        if ($mediaMode === 'background' || $mediaMode === 'side') {
            try {
                $resolved = $this->localPublicImageAsset(
                    $imageUrl,
                    $sourceRoot,
                    $sourceFile,
                    $mediaMode === 'background' ? 'MARKDOWN_HERO_BACKGROUND' : 'MARKDOWN_HERO_SIDE_IMAGE',
                    $mediaMode === 'background' ? 'Hero background image' : 'Hero side image',
                );
                $backgroundUrl = $mediaMode === 'background' ? $resolved : '';
                $sideImageUrl = $mediaMode === 'side' ? $resolved : '';
            } catch (PortableConfigurationException $exception) {
                throw $this->locatedHeroException(
                    $exception,
                    $sourceRoot,
                    $sourceFile,
                    $this->heroImageLine($markdown, $sourceLine),
                    '/document/hero/image',
                );
            }
        }

        $content = trim((string) $rendered);
        $content = preg_replace_callback(
            '/^<h1(?<attributes>[^>]*)>/u',
            static fn (array $match): string => '<h1' . (string) $match['attributes'] . ' class="m-0">',
            $content,
            1,
        ) ?? $content;

        $image = '';
        if ($imageCount === 1) {
            $content = preg_replace_callback(
                '/<p><img(?<attributes>[^>]*)\s*\/?><\/p>/u',
                static function (array $match) use (&$image, $mediaMode, $sideImageUrl): string {
                    if ($mediaMode === 'background' || $mediaMode === 'none') {
                        return '';
                    }
                    $attributes = rtrim((string) $match['attributes']);
                    $decorative = preg_match('/\balt=""/u', $attributes) === 1
                        ? ' aria-hidden="true"'
                        : '';
                    // A media=side image from the project's /assets/ is
                    // published like a hero background: a page-relative URL
                    // (right under a locale prefix or base_url) and the
                    // receipt that copies the file into the build.
                    $receipt = '';
                    if ($sideImageUrl !== '') {
                        $attributes = (string) preg_replace('/\bsrc="[^"]*"/u', 'src="' . $sideImageUrl . '"', $attributes, 1);
                        $receipt = ' data-docara-publish-local-asset';
                    }
                    $image = '<div class="min-w-0 flex items-cross-center content-main-center">'
                        . '<img data-docara-media="hero" loading="eager" fetchpriority="high" decoding="async"'
                        . $decorative . $attributes . $receipt . '>'
                        . '</div>';

                    return '';
                },
                $content,
                1,
            ) ?? $content;
        }

        if ($actionCount > 0) {
            $actionIndex = 0;
            $content = preg_replace_callback(
                '/<p><a(?<attributes>[^>]*)>(?<label>.*?)<\/a><\/p>/su',
                static function (array $match) use (&$actionIndex): string {
                    $type = $actionIndex === 0 ? 'primary' : 'on-surface sf-button--outline';
                    $actionIndex++;

                    return '<a data-docara-hero-action class="sf-button sf-button--default sf-button--'
                        . $type
                        . ' sf-button--size-1 box-border h-c8 lg:h-d0 inline-flex items-cross-center content-main-center decoration-none w-full sm:w-auto sm:self-cross-start"'
                        . (string) $match['attributes'] . '><span class="sf-button-text-container">'
                        . (string) $match['label'] . '</span></a>';
                },
                $content,
                2,
            ) ?? $content;
            $content = preg_replace(
                '/(?<actions>(?:<a data-docara-hero-action\b.*?<\/a>\s*){1,2})/su',
                '<div data-docara-hero-actions class="flex flex-wrap items-cross-center gap-1/3">$1</div>',
                $content,
                1,
            ) ?? $content;
        }

        // The effect's data goes after the actions in the text column, so it
        // is never inside the aria-hidden scene and the page reads it by id.
        $content .= $this->heroEffectData($attributes, $sourceRoot);

        $side = $this->catalogueChoice($attributes['side'] ?? 'right', 'hero', 'side');
        if (isset($attributes['side']) && $variant !== 'split') {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_MEDIA_VARIANT_INCOMPATIBLE',
                'Hero side requires layout=split.',
            );
        }
        // A split hero with an effect and no image draws the effect as its
        // scene in the second half, so the moving pattern never runs under
        // the text: the text keeps its half on the hero's own surface, and
        // below lg the scene stands under the text. Only a hero that writes
        // layout=split asks for it: the default split hero and media=none keep
        // the effect behind the whole hero, as before.
        $scene = '';
        if (isset($attributes['layout']) && $variant === 'split' && $effect !== '' && $image === '' && ! in_array($mediaMode, ['background', 'none'], true)) {
            $scene = '<div data-docara-hero-scene aria-hidden="true" class="min-w-0 radius-surface overflow-hidden'
                . ($side === 'left' ? ' lg:order-first' : '') . '"' . $effect . '></div>';
        } elseif ($side === 'left' && $image !== '') {
            $image = (string) preg_replace('/\A<div class="min-w-0 /', '<div class="min-w-0 lg:order-first ', $image, 1);
        }
        $columns = $variant === 'split' && ($image !== '' || $scene !== '') ? 'grid-col-1 lg:grid-col-2' : 'grid-col-1';
        $alignment = $variant === 'centered' ? ' text-center items-cross-center' : '';
        if ($mediaMode === 'background') {
            $overlay = $this->catalogueChoice($attributes['overlay'] ?? 'dark', 'hero', 'overlay');
            $surfaceProps = [
                'width' => 'full',
                'content_width' => 'container',
                'background_fit' => $this->catalogueChoice($attributes['background_fit'] ?? 'cover', 'hero', 'background_fit'),
                'background_x' => $this->catalogueChoice($attributes['background_x'] ?? 'center', 'hero', 'background_x'),
                'background_y' => $this->catalogueChoice($attributes['background_y'] ?? 'center', 'hero', 'background_y'),
                'overlay' => $overlay,
                'overlay_strength' => $this->catalogueChoice($attributes['overlay_strength'] ?? 'medium', 'hero', 'overlay_strength'),
                'padding' => $padding,
                'tone' => $overlay === 'dark' ? 'contrast' : 'default',
            ];

            return $this->surfaces->renderSemanticBackground(
                'hero',
                $variant,
                $surfaceProps,
                '<div class="min-w-0 flex flex-col gap-2' . $alignment . '">' . $content . '</div>',
                $backgroundUrl,
                true,
            );
        }

        $frame = $this->surfaces->renderSemanticFrame(
            semanticBlock: 'hero',
            variant: $variant,
            tone: 'muted',
            padding: $padding,
            twoColumns: $columns === 'grid-col-1 lg:grid-col-2',
            content: '<div class="min-w-0 flex flex-col gap-2' . $alignment . '">' . $content . '</div>',
            media: $scene !== '' ? $scene : $image,
        );
        if ($effect === '' || $scene !== '') {
            return $frame;
        }
        $marked = preg_replace('/\A<section data-docara-block="hero"/', '<section data-docara-block="hero"' . $effect, $frame, 1, $count);
        if (! is_string($marked) || $count !== 1) {
            throw new \LogicException('MARKDOWN_HERO_EFFECT_ANCHOR_MISSING');
        }

        return $marked;
    }

    /**
     * The SIMAI Framework declarative effect mount of a hero (simai.effect
     * 1.1, SF.Effects): `effect` is a catalogue id or the https address of an
     * effect.json, `effect_theme` the placement's theme mode and
     * `effect_settings` a JSON object of stored settings. The Framework
     * Loader mounts the effect and gives the hero the theme it draws, so the
     * hero text follows that theme. Returns the escaped attributes, or ''.
     *
     * @param  array<string,string>  $attributes
     */
    private function heroEffect(array $attributes): string
    {
        if (! isset($attributes['effect'])) {
            if (isset($attributes['effect_theme']) || isset($attributes['effect_settings']) || isset($attributes['effect_data'])) {
                throw new PortableConfigurationException(
                    'MARKDOWN_HERO_EFFECT_REQUIRED',
                    'Hero effect_theme, effect_settings and effect_data require effect.',
                );
            }

            return '';
        }
        $reference = $attributes['effect'];
        if (preg_match('/\A[a-z][a-z0-9-]{1,40}\z/D', $reference) !== 1
            && (strlen($reference) > 2048
                || preg_match('#\Ahttps://[A-Za-z0-9](?:[A-Za-z0-9.-]*[A-Za-z0-9])?(?::[0-9]{1,5})?(?:/[A-Za-z0-9._~%@+-]+)*/effect\.json\z#D', $reference) !== 1)
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_INVALID',
                'Hero effect must be a catalogue id such as aurora-curtain or an https address ending in /effect.json.',
            );
        }
        $html = ' data-sf-effect="' . htmlspecialchars($reference, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8') . '"';
        if (isset($attributes['effect_theme'])) {
            $theme = $this->catalogueChoice($attributes['effect_theme'], 'hero', 'effect_theme');
            $html .= ' data-sf-effect-theme="' . $theme . '"';
        }
        if (isset($attributes['effect_settings'])) {
            try {
                $settings = json_decode($attributes['effect_settings'], false, 16, JSON_THROW_ON_ERROR);
            } catch (\JsonException $exception) {
                throw new PortableConfigurationException(
                    'MARKDOWN_HERO_EFFECT_SETTINGS_INVALID',
                    'Hero effect_settings must be a JSON object.',
                    $exception,
                );
            }
            if (! $settings instanceof \stdClass) {
                throw new PortableConfigurationException(
                    'MARKDOWN_HERO_EFFECT_SETTINGS_INVALID',
                    'Hero effect_settings must be a JSON object.',
                );
            }
            $html .= ' data-sf-effect-settings="' . htmlspecialchars(
                json_encode($settings, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5,
                'UTF-8',
            ) . '"';
        }

        return $html;
    }

    /**
     * `effect_data` names a JSON file in the site folder that the hero's
     * effect reads from the page: Docara embeds it, re-encoded, as
     * `<script type="application/json" id="<effect name>">`, and does not
     * read its format. The name is the catalogue id, or the folder that
     * holds an effect.json address. Returns the script, or ''.
     *
     * @param  array<string,string>  $attributes
     */
    private function heroEffectData(array $attributes, ?string $sourceRoot): string
    {
        if (! isset($attributes['effect_data'])) {
            return '';
        }
        $reference = (string) $attributes['effect'];
        $name = str_ends_with($reference, '/effect.json') ? basename(dirname((string) parse_url($reference, PHP_URL_PATH))) : $reference;
        if (preg_match('/\A[a-z][a-z0-9-]{1,40}\z/D', $name) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                "Hero effect_data needs an effect name for the script id; the effect address gives [$name].",
            );
        }
        $data = trim($attributes['effect_data']);
        if ($sourceRoot === null || $data === '' || str_contains($data, "\0") || str_contains($data, '\\')
            || str_starts_with($data, '/') || preg_match('/\A[A-Za-z]:/D', $data) === 1
            || in_array('..', explode('/', $data), true)
            || strtolower(pathinfo($data, PATHINFO_EXTENSION)) !== 'json'
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                "Hero effect_data [$data] must be a .json path inside the site folder, relative to it.",
            );
        }
        $root = realpath($sourceRoot);
        $lexical = $root === false ? false : $root . '/' . $data;
        if ($lexical === false || ! file_exists($lexical)) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_DATA_MISSING',
                "Hero effect_data [$data] is not a file in the site folder.",
            );
        }
        $path = realpath($lexical);
        if ($path === false || is_link($lexical) || ! is_file($path)
            || ! str_starts_with($path, $root . DIRECTORY_SEPARATOR)
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_DATA_UNSAFE',
                "Hero effect_data [$data] is a link or lies outside the site folder.",
            );
        }
        $source = file_get_contents($path);
        if (! is_string($source) || strlen($source) > 1048576) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_DATA_INVALID',
                "Hero effect_data [$data] is unreadable or larger than 1 MiB.",
            );
        }
        try {
            $value = json_decode($source, false, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new PortableConfigurationException(
                'MARKDOWN_HERO_EFFECT_DATA_INVALID',
                "Hero effect_data [$data] is not valid JSON.",
                $exception,
            );
        }

        // Re-encoded so no "</script", "<!--" or "&" sequence can end the
        // script or change how the page reads it.
        return '<script type="application/json" id="' . $name . '">' . json_encode(
            $value,
            JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION,
        ) . '</script>';
    }

    /** @param array<string,string> $attributes */
    private function renderLogos(RenderedContentInterface $rendered, array $attributes): string
    {
        $this->assertAttributes($attributes, 'logos');
        $tone = $this->catalogueChoice($attributes['tone'] ?? 'default', 'logos', 'tone');
        $root = $rendered->getDocument()->firstChild();
        if (! $root instanceof ListBlock
            || $root->getListData()->type !== ListBlock::TYPE_BULLET
            || $root->next() !== null
        ) {
            throw new PortableConfigurationException(
                'MARKDOWN_LOGOS_UNORDERED_LIST_REQUIRED',
                'A logos block must contain one flat unordered Markdown list.',
            );
        }

        $items = iterator_to_array($root->children());
        if (count($items) < 2 || count($items) > 12) {
            throw new PortableConfigurationException(
                'MARKDOWN_LOGOS_ITEM_COUNT_INVALID',
                'A logos block must contain between two and twelve items.',
            );
        }
        foreach ($items as $item) {
            if (! $item instanceof ListItem) {
                throw new PortableConfigurationException(
                    'MARKDOWN_LOGOS_ITEM_CONTENT_INVALID',
                    'Every logos item must contain one Markdown paragraph.',
                );
            }
            $paragraph = $item->firstChild();
            if (! $paragraph instanceof Paragraph
                || $paragraph->next() !== null
                || ! $this->paragraphHasBoundedInlineContent($paragraph, allowImage: true)
            ) {
                throw new PortableConfigurationException(
                    'MARKDOWN_LOGOS_ITEM_CONTENT_INVALID',
                    'Every logos item must contain one bounded text, link or image paragraph.',
                );
            }
        }

        $content = trim((string) $rendered);
        $content = preg_replace(
            '/^<ul>/u',
            // The page keeps the data-tone marker the block always wrote, so
            // site styles that select data-tone="normal" keep matching.
            '<ul data-docara-block="logos" data-tone="' . ($tone === 'default' ? 'normal' : $tone)
                . '" class="grid grid-col-2 md:grid-col-3 lg:grid-col-6 gap-2 list-none m-0 m-bottom-1 p-0">',
            $content,
            1,
        ) ?? $content;
        $content = preg_replace(
            '/<img(?<attributes>[^>]*)\s*\/?>/u',
            '<img data-docara-media="logo" loading="lazy" decoding="async"$1>',
            $content,
        ) ?? $content;

        return preg_replace(
            '/<li>/u',
            '<li class="min-w-0 flex items-cross-center content-main-center' . ($tone === 'muted' ? ' color-on-surface-variant' : '') . '">',
            $content,
        ) ?? $content;
    }

    private function renderShowcase(RenderedContentInterface $rendered): string
    {
        return $this->renderMediaSection(
            rendered: $rendered,
            block: 'showcase',
            headingLevel: 2,
            imageRequired: true,
            actionRequired: false,
            surfaceTone: 'default',
        );
    }

    /** @param array<string,string> $attributes */
    private function renderSurface(
        string $markdown,
        array $attributes,
        ?string $sourceRoot,
        ?string $sourceFile,
    ): string {
        $content = trim($this->renderCompiled($markdown, $sourceRoot, $sourceFile));

        return $this->renderSurfaceContent($content, $attributes, $sourceRoot, $sourceFile);
    }

    /** @param array<string,string> $attributes */
    private function renderSurfaceContent(
        string $content,
        array $attributes,
        ?string $sourceRoot,
        ?string $sourceFile,
    ): string {
        $this->assertAttributes($attributes, 'surface');
        $props = [
            'width' => $this->catalogueChoice($attributes['width'] ?? 'content', 'surface', 'width'),
            'content_width' => $this->catalogueChoice($attributes['content_width'] ?? 'container', 'surface', 'content_width'),
            'background_fit' => $this->catalogueChoice($attributes['background_fit'] ?? 'cover', 'surface', 'background_fit'),
            'background_x' => $this->catalogueChoice($attributes['background_x'] ?? 'center', 'surface', 'background_x'),
            'background_y' => $this->catalogueChoice($attributes['background_y'] ?? 'center', 'surface', 'background_y'),
            'overlay' => $this->catalogueChoice($attributes['overlay'] ?? 'none', 'surface', 'overlay'),
            'overlay_strength' => $this->catalogueChoice($attributes['overlay_strength'] ?? 'medium', 'surface', 'overlay_strength'),
            'padding' => $this->catalogueChoice($attributes['padding'] ?? 'md', 'surface', 'padding'),
            'tone' => $this->catalogueChoice($attributes['tone'] ?? 'default', 'surface', 'tone'),
        ];
        $background = trim($attributes['background_image'] ?? '');
        if ($background === '' && array_intersect(array_keys($attributes), ['background_fit', 'background_x', 'background_y']) !== []) {
            throw new PortableConfigurationException('MARKDOWN_SURFACE_BACKGROUND_REQUIRED', 'Surface background positioning requires background_image.');
        }
        if ($props['overlay'] === 'none' && array_key_exists('overlay_strength', $attributes)) {
            throw new PortableConfigurationException('MARKDOWN_SURFACE_OVERLAY_REQUIRED', 'Surface overlay_strength requires a light or dark overlay.');
        }
        if ($props['overlay'] !== 'none' && $background === '') {
            throw new PortableConfigurationException('MARKDOWN_SURFACE_BACKGROUND_REQUIRED', 'Surface overlay requires background_image.');
        }
        $backgroundUrl = $background === '' ? '' : $this->localSurfaceAsset($background, $sourceRoot, $sourceFile);
        if ($content === '' || ! $this->containsVisibleText(strip_tags($content))) {
            throw new PortableConfigurationException(
                'MARKDOWN_SURFACE_CONTENT_REQUIRED',
                'Surface requires visible admitted content.',
            );
        }

        return $this->surfaces->render(
            $props,
            $content,
            $backgroundUrl,
            $background !== '',
        );
    }

    private function localSurfaceAsset(string $url, ?string $sourceRoot, ?string $sourceFile): string
    {
        return $this->localPublicImageAsset(
            $url,
            $sourceRoot,
            $sourceFile,
            'MARKDOWN_SURFACE_BACKGROUND',
            'Surface background_image',
        );
    }

    private function localPublicImageAsset(
        string $url,
        ?string $sourceRoot,
        ?string $sourceFile,
        string $codePrefix,
        string $label,
    ): string {
        if ($sourceRoot === null
            || str_contains($url, "\0")
            || preg_match('/[\x00-\x1F\x7F]/u', $url) === 1
            || ! str_starts_with($url, '/assets/')
            || str_starts_with($url, '//')
            || str_contains($url, '..')
            || str_contains($url, '\\')
            || str_contains($url, '?')
            || str_contains($url, '#')
        ) {
            throw new PortableConfigurationException(
                $codePrefix . '_UNSAFE',
                "$label must be a local /assets/ path.",
            );
        }
        $root = realpath($sourceRoot);
        $assetLexical = $root === false ? false : $root . '/assets';
        $lexical = $root === false ? false : $root . '/' . ltrim($url, '/');
        $assetRoot = $assetLexical === false ? false : realpath($assetLexical);
        $path = $lexical === false ? false : realpath($lexical);
        $extension = strtolower(pathinfo($url, PATHINFO_EXTENSION));
        if ($root !== false && $lexical !== false && $path === false
            && $this->hasCaseInsensitivePathMatch($root, ltrim($url, '/'))) {
            throw new PortableConfigurationException(
                $codePrefix . '_CASE_MISMATCH',
                "$label [$url] does not match filesystem case.",
            );
        }
        if ($root === false || $assetRoot === false || $path === false
            || $assetLexical === false || $lexical === false
            || is_link($assetLexical) || is_link($lexical) || ! is_file($path)
            || ! str_starts_with($assetRoot, $root . DIRECTORY_SEPARATOR)
            || ! str_starts_with($path, $assetRoot . DIRECTORY_SEPARATOR)
            || ! in_array($extension, ['avif', 'gif', 'jpeg', 'jpg', 'png', 'svg', 'webp'], true)
            || ((int) (lstat($lexical)['nlink'] ?? 0)) !== 1
        ) {
            throw new PortableConfigurationException(
                $codePrefix . '_UNSAFE',
                "$label [$url] is missing or outside the admitted asset root.",
            );
        }
        $relative = ltrim($url, '/');
        $cursor = $root;
        foreach (explode('/', $relative) as $segment) {
            $names = scandir($cursor);
            if (! is_array($names) || ! in_array($segment, $names, true)) {
                throw new PortableConfigurationException(
                    $codePrefix . '_CASE_MISMATCH',
                    "$label [$url] does not match filesystem case.",
                );
            }
            $cursor .= DIRECTORY_SEPARATOR . $segment;
            if (is_link($cursor)) {
                throw new PortableConfigurationException(
                    $codePrefix . '_UNSAFE',
                    "$label [$url] crosses a symbolic link.",
                );
            }
        }
        if ($cursor !== $lexical) {
            throw new PortableConfigurationException(
                $codePrefix . '_CASE_MISMATCH',
                "$label [$url] does not match filesystem case.",
            );
        }

        $relativeSource = $sourceFile === null || $root === false
            ? ''
            : ltrim(str_replace('\\', '/', substr($sourceFile, strlen($root))), '/');
        if (preg_match('#^content/[^/]+/(?<route>.+)\.md$#D', $relativeSource, $match) !== 1) {
            throw new PortableConfigurationException(
                $codePrefix . '_CONTEXT_INVALID',
                "$label requires an authored locale page context.",
            );
        }
        $route = (string) $match['route'];
        $segments = array_values(array_filter(explode('/', $route), static fn (string $part): bool => $part !== ''));
        if (($segments[array_key_last($segments)] ?? null) === 'index') {
            array_pop($segments);
        }
        $relativeUrl = str_repeat('../', count($segments)) . ltrim($url, '/');

        return $this->escapeHtml($relativeUrl);
    }

    private function hasCaseInsensitivePathMatch(string $root, string $relative): bool
    {
        $cursor = $root;
        $mismatched = false;
        foreach (explode('/', $relative) as $segment) {
            if (! is_dir($cursor) || is_link($cursor)) {
                return false;
            }
            $names = scandir($cursor);
            if (! is_array($names)) {
                return false;
            }
            $match = null;
            foreach ($names as $name) {
                if ($name === $segment) {
                    $match = $name;
                    break;
                }
                if ($name !== '.' && $name !== '..' && strcasecmp($name, $segment) === 0) {
                    $match = $name;
                }
            }
            if ($match === null) {
                return false;
            }
            $mismatched = $mismatched || $match !== $segment;
            $cursor .= DIRECTORY_SEPARATOR . $match;
        }

        return $mismatched && (file_exists($cursor) || is_link($cursor));
    }

    private function heroImageLine(string $markdown, int $sourceLine): int
    {
        foreach (preg_split('/\R/u', $markdown) ?: [] as $offset => $line) {
            if (preg_match('/^\s*!\[[^]]*]\(/u', $line) === 1) {
                return $sourceLine + $offset;
            }
        }

        return $sourceLine;
    }

    private function locatedHeroException(
        PortableConfigurationException $exception,
        ?string $sourceRoot,
        ?string $sourceFile,
        int $line,
        string $pointer,
    ): PortableConfigurationException {
        return new PortableConfigurationException(
            $exception->errorCode,
            $exception->getMessage(),
            $exception,
            $this->diagnosticSource($sourceRoot, $sourceFile),
            $pointer,
            $line,
            1,
        );
    }

    private function locatedHeroImageError(
        string $code,
        string $message,
        string $markdown,
        ?string $sourceRoot,
        ?string $sourceFile,
        int $sourceLine,
    ): PortableConfigurationException {
        return new PortableConfigurationException(
            $code,
            $message,
            null,
            $this->diagnosticSource($sourceRoot, $sourceFile),
            '/document/hero/image',
            $this->heroImageLine($markdown, $sourceLine),
            1,
        );
    }

    private function renderPromo(RenderedContentInterface $rendered): string
    {
        return $this->renderMediaSection(
            rendered: $rendered,
            block: 'promo',
            headingLevel: 2,
            imageRequired: false,
            actionRequired: true,
            surfaceTone: 'muted',
        );
    }

    private function renderMediaSection(
        RenderedContentInterface $rendered,
        string $block,
        int $headingLevel,
        bool $imageRequired,
        bool $actionRequired,
        string $surfaceTone,
    ): string {
        $nodes = iterator_to_array($rendered->getDocument()->children());
        $heading = $nodes[0] ?? null;
        if (! $heading instanceof Heading || $heading->getLevel() !== $headingLevel) {
            throw new PortableConfigurationException(
                'MARKDOWN_' . strtoupper($block) . '_HEADING_REQUIRED',
                "A $block block must start with one level-$headingLevel Markdown heading.",
            );
        }

        $descriptionCount = 0;
        $actionCount = 0;
        $imageCount = 0;
        $phase = 'description';
        foreach (array_slice($nodes, 1) as $index => $node) {
            if (! $node instanceof Paragraph) {
                throw new PortableConfigurationException(
                    'MARKDOWN_' . strtoupper($block) . '_STRUCTURE_INVALID',
                    "A $block block may contain only bounded Markdown paragraphs.",
                );
            }
            $first = $node->firstChild();
            if ($first instanceof Image && $first->next() === null) {
                if ($imageCount > 0 || $index !== count($nodes) - 2) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_' . strtoupper($block) . '_STRUCTURE_INVALID',
                        "A $block block may end with at most one image.",
                    );
                }
                $this->assertSafeUrl(
                    $first->getUrl(),
                    'MARKDOWN_' . strtoupper($block) . '_IMAGE_UNSAFE',
                );
                if ($block === 'showcase'
                    && ! $this->containsVisibleText($this->inlineVisibleText($first))
                ) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_SHOWCASE_IMAGE_ALT_REQUIRED',
                        'A showcase image must have meaningful alternative text.',
                    );
                }
                $imageCount++;
                $phase = 'image';

                continue;
            }
            if ($first instanceof Link && $first->next() === null) {
                if ($phase === 'image' || $actionCount > 0) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_' . strtoupper($block) . '_STRUCTURE_INVALID',
                        "A $block action must follow the description and precede the optional image.",
                    );
                }
                $this->assertSafeUrl(
                    $first->getUrl(),
                    'MARKDOWN_' . strtoupper($block) . '_LINK_UNSAFE',
                );
                if (! $this->containsVisibleText($this->inlineVisibleText($first))) {
                    throw new PortableConfigurationException(
                        'MARKDOWN_' . strtoupper($block) . '_LINK_REQUIRED',
                        "A $block action must have an accessible text label.",
                    );
                }
                $actionCount++;
                $phase = 'action';

                continue;
            }
            if ($phase !== 'description' || ! $this->paragraphHasBoundedInlineContent($node)) {
                throw new PortableConfigurationException(
                    'MARKDOWN_' . strtoupper($block) . '_STRUCTURE_INVALID',
                    ucfirst($block) . ' description paragraphs must precede the action and media.',
                );
            }
            $descriptionCount++;
        }

        if ($descriptionCount < 1 || $descriptionCount > 2) {
            throw new PortableConfigurationException(
                'MARKDOWN_' . strtoupper($block) . '_DESCRIPTION_REQUIRED',
                "A $block block must contain one or two description paragraphs.",
            );
        }
        if ($imageRequired && $imageCount !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_' . strtoupper($block) . '_IMAGE_REQUIRED',
                "A $block block must contain one image.",
            );
        }
        if ($actionRequired && $actionCount !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_' . strtoupper($block) . '_LINK_REQUIRED',
                "A $block block must contain one action link.",
            );
        }

        $content = trim((string) $rendered);
        $content = preg_replace_callback(
            '/^<h' . $headingLevel . '(?<attributes>[^>]*)>/u',
            static fn (array $match): string => '<h' . $headingLevel
                . (string) $match['attributes'] . ' class="m-0">',
            $content,
            1,
        ) ?? $content;

        $image = '';
        if ($imageCount === 1) {
            $content = preg_replace_callback(
                '/<p><img(?<attributes>[^>]*)\s*\/?><\/p>/u',
                static function (array $match) use (&$image, $block): string {
                    $attributes = rtrim((string) $match['attributes']);
                    $decorative = preg_match('/\balt=""/u', $attributes) === 1
                        ? ' aria-hidden="true"'
                        : '';
                    $image = '<div class="min-w-0 flex items-cross-center content-main-center">'
                        . '<img data-docara-media="' . $block . '" loading="lazy" decoding="async"'
                        . $decorative . $attributes . '>'
                        . '</div>';

                    return '';
                },
                $content,
                1,
            ) ?? $content;
        }
        if ($actionCount === 1) {
            $content = preg_replace_callback(
                '/<p><a(?<attributes>[^>]*)>(?<label>.*?)<\/a><\/p>/su',
                static fn (array $match): string => '<a data-docara-' . $block
                    . '-action class="sf-button sf-button--default sf-button--primary sf-button--size-1 inline-flex items-cross-center content-main-center decoration-none w-full sm:w-auto sm:self-cross-start"'
                    . (string) $match['attributes'] . '><span class="sf-button-text-container">'
                    . (string) $match['label'] . '</span></a>',
                $content,
                1,
            ) ?? $content;
        }

        $columns = $image === '' ? 'grid-col-1' : 'grid-col-1 lg:grid-col-2';

        return $this->surfaces->renderSemanticFrame(
            semanticBlock: $block,
            variant: '',
            tone: $surfaceTone,
            padding: 'xl',
            twoColumns: $columns === 'grid-col-1 lg:grid-col-2',
            content: '<div class="min-w-0 flex flex-col gap-2">' . $content . '</div>',
            media: $image,
        );
    }

    /**
     * @param  array<string,string>  $attributes
     * @param  array<string,mixed>  $exampleSettings
     * @param  array<string,mixed>  $codeSettings
     */
    private function renderColumns(
        string $markdown,
        string $referenceDefinitions,
        array $attributes = [],
        ?string $sourceRoot = null,
        ?string $sourceFile = null,
        int $sourceLine = 1,
        array $exampleSettings = [],
        array $codeSettings = [],
    ): string {
        $this->assertAttributes($attributes, 'columns');
        $regions = $this->columnRegions->parse($markdown);
        $count = count($regions);
        $ratio = null;
        if (isset($attributes['ratio'])) {
            $ratio = $this->catalogueChoice($attributes['ratio'], 'columns', 'ratio');
            if (count(explode('/', $ratio)) !== $count) {
                throw new PortableConfigurationException(
                    'MARKDOWN_COLUMNS_RATIO_MISMATCH',
                    "Columns [ratio=$ratio] names " . count(explode('/', $ratio)) . " shares, but the block has $count regions.",
                );
            }
        }
        $content = [];
        foreach ($regions as $region) {
            if ($referenceDefinitions !== '') {
                $region = $referenceDefinitions . "\n\n" . $region;
            }
            // A region may hold Docara blocks (an outer ::::columns around
            // :::details or :::card); those render as on the page itself.
            $html = trim(preg_match('/^:::/m', $region) === 1
                ? $this->renderCompiled($region, $sourceRoot, $sourceFile, $sourceLine, $exampleSettings, $codeSettings)
                : (string) $this->converter->convert($region));
            if ($html === '') {
                throw new PortableConfigurationException(
                    'MARKDOWN_COLUMNS_REGION_EMPTY',
                    'Every columns region must render visible Markdown content.',
                );
            }
            $html = preg_replace(
                '/<img(?<attributes>[^>]*)\s*\/?>/u',
                '<img data-docara-media="card" loading="lazy" decoding="async"$1>',
                $html,
            ) ?? $html;
            $content[] = $html;
        }
        [$track, $spans] = $this->columnTracks($attributes, $count, $ratio, implode('', $content));
        $cells = '';
        foreach ($content as $index => $html) {
            $cells .= '<div class="' . trim('min-w-0 ' . $spans[$index]) . '">' . $html . '</div>';
        }

        return '<section data-docara-block="columns" data-docara-columns="' . $count . '"'
            . ($ratio === null ? '' : ' data-docara-columns-ratio="' . $ratio . '"')
            . ' class="' . (str_contains($track, 'cq-') ? 'query-container ' : '') . 'm-bottom-1"><div class="' . $track . '">' . $cells . '</div></section>';
    }

    /**
     * The columns row on Framework grid utilities: as many equal tracks as
     * the shares add up to, each column spanning its share, so 2/1 lines up
     * with a three-card grid above it. The row folds into one column below
     * the fold step of its own width (container query variants): md (44rem)
     * for two columns, lg (60rem) for three and four, or what fold names;
     * fold=none never folds. A row holding an inline example folds by the
     * window instead, because a query container would also become the
     * containing block of the example's fixed popups.
     *
     * @param  array<string,string>  $attributes
     * @return array{0: string, 1: list<string>}
     */
    private function columnTracks(array $attributes, int $count, ?string $ratio, string $html): array
    {
        $gap = $this->catalogueChoice($attributes['gap'] ?? '2', 'columns', 'gap');
        $fold = isset($attributes['fold']) ? $this->catalogueChoice($attributes['fold'], 'columns', 'fold') : null;
        $align = isset($attributes['align']) ? $this->catalogueChoice($attributes['align'], 'columns', 'align') : null;
        $variant = str_contains($html, 'data-docara-example') ? '' : 'cq-';
        $prefix = static fn (string $step): string => $step === 'none' ? '' : $variant . $step . ':';
        $shares = $ratio === null ? array_fill(0, $count, 1) : array_map('intval', explode('/', $ratio));
        $total = array_sum($shares);
        if ($fold === null && $ratio === null && $count > 2) {
            // Equal columns without a fold step keep today's two steps:
            // two across from md, all of them from lg.
            $track = 'grid grid-col-1 ' . $prefix('md') . 'grid-col-2 ' . $prefix('lg') . 'grid-col-' . $count;
        } else {
            $step = $fold ?? ($count === 2 ? 'md' : 'lg');
            $track = $step === 'none'
                ? 'grid grid-col-' . $total
                : 'grid grid-col-1 ' . $prefix($step) . 'grid-col-' . $total;
        }
        $spanStep = $fold ?? ($count === 2 ? 'md' : 'lg');
        $spans = array_map(
            static fn (int $share): string => $share > 1 ? $prefix($spanStep) . 'col-span-' . $share : '',
            $shares,
        );

        return [$track . ' gap-' . $gap . ($align === null ? '' : ' items-cross-' . $align), $spans];
    }

    /**
     * A block narrower than the column it stands in: width is a share of
     * that column on the Framework twelve-track grid (1/2 spans 6 tracks,
     * 2/3 spans 8), aligned to its start, centre or end. Below the md step of
     * the block's own width (44rem) it takes the whole column. The tracks it
     * starts at for centre and end come from the shell stylesheet until the
     * Framework pair carries cq-md:col-start-N; inside a block that holds an
     * inline example it folds by the window, as columns do.
     *
     * @param  array<string,string>  $attributes
     */
    private function renderWidthContainer(
        string $markdown,
        string $referenceDefinitions,
        array $attributes,
        ?string $sourceRoot,
        ?string $sourceFile,
        int $sourceLine,
        array $exampleSettings = [],
        array $codeSettings = [],
    ): string {
        $this->assertAttributes($attributes, 'container');
        if (! isset($attributes['width'])) {
            throw new PortableConfigurationException(
                'MARKDOWN_CONTAINER_WIDTH_REQUIRED',
                'A container block needs width: a share of the column (1/4, 1/3, 1/2, 2/3, 3/4) or full.',
            );
        }
        $width = $this->catalogueChoice($attributes['width'], 'container', 'width');
        $align = $this->catalogueChoice($attributes['align'] ?? 'start', 'container', 'align');
        $region = $referenceDefinitions === '' ? $markdown : $referenceDefinitions . "\n\n" . $markdown;
        $html = trim(preg_match('/^:::/m', $markdown) === 1
            ? $this->renderCompiled($region, $sourceRoot, $sourceFile, $sourceLine, $exampleSettings, $codeSettings)
            : (string) $this->converter->convert($region));
        if (! $this->containsVisibleText(strip_tags($html)) && preg_match('/<(img|section|aside|figure|article|div)\b/u', $html) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_CONTAINER_CONTENT_REQUIRED',
                'A container block must hold visible Markdown content.',
            );
        }
        $span = match ($width) {
            '1/4' => 3,
            '1/3' => 4,
            '1/2' => 6,
            '2/3' => 8,
            '3/4' => 9,
            'full' => 12,
        };
        $start = match ($align) {
            'start' => 1,
            'center' => intdiv(12 - $span, 2) + 1,
            'end' => 13 - $span,
        };
        if ($align === 'center' && (12 - $span) % 2 !== 0) {
            throw new PortableConfigurationException(
                'MARKDOWN_CONTAINER_ALIGN_INVALID',
                "A container of width [$width] cannot stand in the centre of the twelve column tracks; use 1/3, 1/2 or 2/3, or align it to the start or the end.",
            );
        }
        $variant = str_contains($html, 'data-docara-example') ? 'md:' : 'cq-md:';
        $cell = 'min-w-0 col-span-12' . ($span === 12 ? '' : ' ' . $variant . 'col-span-' . $span);

        return '<section data-docara-block="container" data-docara-width-share="' . $width . '" data-align="' . $align . '"'
            . ($start > 1 && $span < 12 ? ' data-docara-track-start="' . $start . '"' : '')
            . ' class="' . ($variant === 'md:' ? '' : 'query-container ') . 'm-bottom-1"><div class="grid grid-col-12"><div class="' . $cell . '">'
            . $html . '</div></div></section>';
    }

    private function containsVisibleText(string $text): bool
    {
        return preg_match('/[\p{L}\p{N}\p{P}\p{S}]/u', $text) === 1;
    }

    private function assertSafeUrl(string $url, string $errorCode): void
    {
        if (preg_match(RegexHelper::REGEX_UNSAFE_PROTOCOL, $url) === 1) {
            throw new PortableConfigurationException(
                $errorCode,
                'A Docara landing block cannot use an unsafe URL protocol.',
            );
        }
    }

    private function inlineVisibleText(Node $root): string
    {
        $text = '';
        $walker = $root->walker();
        while (($event = $walker->next()) !== null) {
            if (! $event->isEntering()) {
                continue;
            }
            $node = $event->getNode();
            if ($node instanceof Text || $node instanceof Code) {
                $text .= $node->getLiteral();
            }
        }

        return $text;
    }

    private function paragraphHasBoundedInlineContent(Paragraph $paragraph, bool $allowImage = false): bool
    {
        $visible = '';
        $walker = $paragraph->walker();
        while (($event = $walker->next()) !== null) {
            if (! $event->isEntering()) {
                continue;
            }
            $node = $event->getNode();
            if (! $node instanceof Paragraph
                && ! $node instanceof Text
                && ! $node instanceof Code
                && ! $node instanceof Emphasis
                && ! $node instanceof Strong
                && ! $node instanceof Link
                && ! $node instanceof Newline
                && ! $node instanceof Strikethrough
                && (! $allowImage || ! $node instanceof Image)
            ) {
                return false;
            }
            if ($node instanceof Link || $node instanceof Image) {
                $this->assertSafeUrl(
                    $node->getUrl(),
                    $node instanceof Image ? 'MARKDOWN_IMAGE_URL_UNSAFE' : 'MARKDOWN_LINK_URL_UNSAFE',
                );
            }
            if ($node instanceof Text || $node instanceof Code) {
                $visible .= $node->getLiteral();
            }
        }

        return $this->containsVisibleText($visible);
    }

    private function decorateNativeMarkdown(string $html, bool $wrap = true): string
    {
        // An inline HTML example is the author's own markup: its code blocks,
        // tables and images are what the example shows (a Framework highlight
        // with its own chrome, say), so Docara's prose decoration skips it.
        [$html, $verbatim] = $this->setAsideInlineHtmlPreviews($html);

        return strtr($this->decorateNativeMarkup($html, $wrap), $verbatim);
    }

    /**
     * Swaps every inline HTML example root for a token and returns the
     * tokens with the markup they stand for.
     *
     * @return array{0:string,1:array<string,string>}
     */
    private function setAsideInlineHtmlPreviews(string $html): array
    {
        $marker = '<div data-docara-example-inline-preview="html"';
        $verbatim = [];
        $offset = 0;
        while (($start = strpos($html, $marker, $offset)) !== false) {
            if (preg_match_all('/<div\b|<\/div>/i', $html, $tags, PREG_OFFSET_CAPTURE, $start) === false) {
                break;
            }
            $depth = 0;
            $end = null;
            foreach ($tags[0] as [$tag, $position]) {
                $depth += $tag[1] === '/' ? -1 : 1;
                if ($depth === 0) {
                    $end = $position + strlen($tag);
                    break;
                }
            }
            if ($end === null) {
                break;
            }
            $seed = hash('sha256', $html);
            do {
                $token = 'DOCARA_INLINE_EXAMPLE_' . substr($seed, 0, 16) . '_' . count($verbatim);
                $seed = hash('sha256', $seed);
            } while (str_contains($html, $token));
            $verbatim[$token] = substr($html, $start, $end - $start);
            $html = substr($html, 0, $start) . $token . substr($html, $end);
            $offset = $start + strlen($token);
        }

        return [$html, $verbatim];
    }

    private function decorateNativeMarkup(string $html, bool $wrap): string
    {
        $html = preg_replace_callback(
            '/<blockquote>\s*<p>(?<content>.*?)\s*\{(?<config>(?=[^{}]*(?:author|source)\s*=)[^{}]+)\}<\/p>\s*<\/blockquote>/su',
            function (array $matches): string {
                $config = str_replace(['“', '”', '‘', '’'], ['"', '"', "'", "'"], (string) $matches['config']);
                $attributes = $this->attributes->parse($config, 'quote');
                $this->assertAttributes($attributes, 'quote');
                $author = trim($attributes['author'] ?? '');
                $source = trim($attributes['source'] ?? '');
                $url = trim($attributes['href'] ?? '');
                if ($author === '' && $source === '') {
                    throw new PortableConfigurationException(
                        'MARKDOWN_QUOTE_ATTRIBUTION_REQUIRED',
                        'An attributed quote requires an author or source.',
                    );
                }
                if ($url !== '') {
                    $this->assertSafeUrl($url, 'MARKDOWN_LINK_URL_UNSAFE');
                }
                $citation = array_values(array_filter([$author, $source], static fn (string $value): bool => $value !== ''));
                $citationHtml = $this->escapeHtml(implode(', ', $citation));
                if ($url !== '') {
                    $citationHtml = '<a href="' . $this->escapeHtml($url)
                        . '" rel="noopener noreferrer">' . $citationHtml . '</a>';
                }

                return '<figure data-docara-native-quote class="m-0 m-bottom-1">'
                    . '<blockquote>' . trim((string) $matches['content'])
                    . '<footer class="color-on-surface-variant p-top-1">— <cite>'
                    . $citationHtml . '</cite></footer></blockquote></figure>';
            },
            $html,
        ) ?? $html;

        $html = preg_replace_callback(
            '/<p><img(?<image>[^>]*)\s*\/>\{(?<config>[^{}]+)\}<\/p>/su',
            function (array $matches): string {
                $config = str_replace(['“', '”', '‘', '’'], ['"', '"', "'", "'"], (string) $matches['config']);
                $attributes = $this->attributes->parse($config, 'image');
                $this->assertAttributes($attributes, 'image');
                $ratio = $this->catalogueChoice($attributes['ratio'] ?? 'auto', 'image', 'ratio');
                $fit = $this->catalogueChoice($attributes['fit'] ?? 'cover', 'image', 'fit');
                $ratioClass = $ratio === 'auto' ? '' : ' ' . $this->aspectRatioClass($ratio);
                $imageClasses = 'w-full' . ($ratio === 'auto' ? '' : ' h-full') . ' object-' . $fit;

                return '<figure data-docara-native-image data-fit="' . $fit
                    . '" class="m-0 m-bottom-1 overflow-hidden radius-surface' . $ratioClass . '">'
                    . '<img' . rtrim((string) $matches['image']) . ' class="' . $imageClasses
                    . '" loading="lazy" decoding="async"></figure>';
            },
            $html,
        ) ?? $html;

        $html = preg_replace_callback(
            '/<table>(?<content>.*?)<\/table>/su',
            static fn (array $matches): string => '<div data-docara-table-scroll class="table-frame m-bottom-1">'
                . '<table class="table table-stripe">'
                . (string) $matches['content'] . '</table></div>',
            $html,
        ) ?? $html;

        // Inline code that shows [!name …] keeps it: the Framework loader
        // would otherwise take it for a shortcode (CodeLinePresenter).
        $html = preg_replace(
            '/(?<!<pre>)<code(?<wrap> ' . PortableInlineCodeRenderer::WRAP_ATTRIBUTE . ')?>(?=[^<]*\[!)/',
            '<code$1 ' . CodeLinePresenter::SHORTCODE_GUARD . '>',
            $html,
        ) ?? $html;

        return preg_replace_callback(
            '/<pre><code(?P<attributes>[^>]*)>(?P<content>.*?)<\/code><\/pre>/s',
            fn (array $matches): string => $this->renderCodeBlock(
                (string) ($matches['attributes'] ?? ''),
                (string) ($matches['content'] ?? ''),
                $wrap,
            ),
            $html,
        ) ?? $html;
    }

    /**
     * One code block: the Framework highlighter's head with the title or
     * the language, the wrap and copy buttons, and the code itself. Line options (numbers,
     * highlight, focus, diff markers, the terminal layout) are worked out
     * here, at build time, by CodeLinePresenter.
     */
    /**
     * @param  array<string, string>|null  $options  already checked options (:::code), or null to read the fence's
     * @param  list<int>|null  $lineNumbers  the file line of each shown line, when numbers follow a file
     */
    private function renderCodeBlock(string $attributes, string $content, bool $wrap, ?array $options = null, ?array $lineNumbers = null): string
    {
        $options ??= [];
        if (preg_match('/\s' . PortableFencedCodeRenderer::OPTIONS_ATTRIBUTE . '="(?<options>[^"]*)"/', $attributes, $optionMatch) === 1) {
            $attributes = str_replace($optionMatch[0], '', $attributes);
            $options = $this->codeFenceOptions(html_entity_decode((string) $optionMatch['options'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }
        $language = 'code';
        if (preg_match('/(?:language|lang)-([a-z0-9_+-]+)/i', $attributes, $languageMatch) === 1) {
            $language = strtolower((string) $languageMatch[1]);
        } elseif (preg_match('/\A\s*&lt;[a-z!][^&]*?(?:&gt;|\s)/i', $content) === 1) {
            // A block without a language whose text opens with a tag is
            // markup: its header names HTML and the highlighter reads it so.
            $language = 'html';
            $attributes = str_contains($attributes, 'class="')
                ? preg_replace('/class="/', 'class="language-html ', $attributes, 1) ?? $attributes
                : $attributes . ' class="language-html"';
        }
        $labels = [
            'html' => 'HTML', 'xhtml' => 'HTML', 'css' => 'CSS', 'js' => 'JavaScript',
            'javascript' => 'JavaScript', 'json' => 'JSON', 'php' => 'PHP', 'bash' => 'Bash',
            'shell' => 'Shell', 'markdown' => 'Markdown', 'md' => 'Markdown',
            'text' => $this->uiCopy['code.plain'], 'plaintext' => $this->uiCopy['code.plain'],
            'code' => $this->uiCopy['code.plain'],
        ];
        $title = trim($options['title'] ?? '');
        $label = $title !== '' ? $title : ($labels[$language] ?? $language);
        $code = $content;
        $lines = null;
        // A block with [!code …] markers needs the presenter even without
        // options; every other block keeps the exact CommonMark text.
        if ($options !== [] || str_contains($content, '[!')) {
            $lines = $this->codeLines->present(
                html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                $language,
                $options,
                $lineNumbers,
            );
            $code = $lines['html'];
        }
        $enhanced = $lines !== null && $lines['enhanced'];
        $blockAttributes = '';
        if ($title !== '') {
            $blockAttributes .= ' data-docara-code-title="' . $this->escapeHtml($title) . '"';
        }
        $blockClasses = '';
        if ($enhanced) {
            $blockAttributes .= ' data-docara-code-lines="' . $lines['lines'] . '"';
            if ($lines['digits'] > 0) {
                $blockAttributes .= ' data-docara-code-digits="' . $lines['digits'] . '"';
            }
            if ($lines['focus']) {
                $blockAttributes .= ' data-docara-code-focus';
            }
            if ($lines['diff']) {
                $blockAttributes .= ' data-docara-code-diff';
            }
            if ($lines['terminal']) {
                $blockAttributes .= ' data-docara-code-layout="terminal"';
                $blockClasses = ' docara-code-block--terminal';
            }
        }

        // The block is the Framework highlighter's own (sf-highlight,
        // sf-code-surface) with its head (sf-highlight__head): the file
        // name or the language in the head's language place (decision C285,
        // look A), the wrap toggle and the copy button. The build writes the
        // head and keeps the highlighter from drawing a second one
        // (data-sf-highlight-chrome="static"): a block whose lines the
        // build wrapped is coloured by the shell, and the highlighter of
        // this pair has no place for a file name.
        return '<div data-docara-code-block data-sf-highlight-chrome="static" data-docara-code-language="' . $this->escapeHtml($language)
            . '" data-docara-code-wrap="' . ($wrap ? 'true' : 'false') . '"' . $blockAttributes
            . ' class="sf-highlight sf-code-surface init docara-code-block' . $blockClasses . ' m-bottom-1">'
            . '<div data-docara-code-head class="sf-highlight__head">'
            . '<span class="sf-highlight__language sf-text-1/2 weight-medium">' . $this->escapeHtml($label) . '</span>'
            . ($wrap ? '<button type="button" data-docara-code-wrap-toggle hidden data-wrap-icon="wrap_text" data-unwrap-icon="format_text_overflow" class="sf-highlight__wrap-toggle sf-icon-button sf-icon-button--size-1/2 sf-icon-button--icon sf-icon-button--ghost sf-icon-button--on-surface flex items-cross-center" aria-label="' . $this->escapeHtml($this->uiCopy['code.wrap']) . '" aria-pressed="false">'
                . '<span aria-hidden="true" class="sf-icon">wrap_text</span></button>' : '')
            . '<button type="button" data-docara-code-copy class="sf-highlight__copy sf-icon-button sf-icon-button--size-1/2 sf-icon-button--icon sf-icon-button--ghost sf-icon-button--on-surface flex items-cross-center" aria-label="' . $this->escapeHtml($this->uiCopy['code.copy']) . '">'
            . '<span aria-hidden="true" class="sf-icon">content_copy</span></button></div>'
            . ($enhanced
                ? '<pre class="sf-code-surface__scroll docara-code-scroll docara-code-scroll--lines"><code' . $attributes . ' data-highlighted="lines" data-docara-code-lines>'
                : '<pre class="sf-code-surface__scroll docara-code-scroll"><code' . $attributes . '>')
            . $code . '</code></pre>'
            . '</div>';
    }

    /**
     * The {…} options of a code fence, checked against the catalogue's
     * native code entry. `{1,4-6}` alone is VitePress shorthand for
     * highlight="1,4-6".
     *
     * @return array<string, string>
     */
    private function codeFenceOptions(string $source): array
    {
        $source = trim($source);
        if (preg_match('/\A\{(?<body>.*)\}\z/sD', $source, $match) !== 1) {
            throw new PortableConfigurationException(
                'MARKDOWN_COMPONENT_ATTRIBUTES_INVALID',
                "A code fence takes its options in one pair of braces after the language, such as ```php {title=\"app.php\" numbers}; found [$source].",
            );
        }
        $body = trim((string) $match['body']);
        if (preg_match('/\A[0-9][0-9,\s-]*\z/D', $body) === 1) {
            return ['highlight' => $body];
        }
        $options = $this->attributes->parse($body, 'fence');
        $this->assertAttributes($options, 'fence');
        if (isset($options['layout'])) {
            $this->catalogueChoice($options['layout'], 'fence', 'layout');
        }

        return $options;
    }

    /** @return array<string, mixed> */
    private function inspectDirectives(string $markdown): array
    {
        try {
            return $this->inspector->inspectDirectives($markdown, DirectiveBlockStartParser::PORTABLE);
        } catch (DirectiveLimitExceeded $exception) {
            throw new PortableConfigurationException(
                $this->directiveLimitErrorCode($exception),
                $exception->getMessage(),
            );
        }
    }

    private function aspectRatioClass(string $ratio): string
    {
        // The Framework aspect-ratio utility has no 21/9 step; the shell
        // defines that one ratio itself (declarative-shell.css).
        return $ratio === '21/9' ? 'docara-aspect-21x9' : 'aspect-' . str_replace('/', 'x', $ratio);
    }

    /** @return array<string, mixed> */
    private function inspectFrameworkDirectives(string $markdown): array
    {
        try {
            return $this->inspector->inspectDirectives($markdown, DirectiveBlockStartParser::FRAMEWORK);
        } catch (DirectiveLimitExceeded $exception) {
            throw new PortableConfigurationException(
                $this->directiveLimitErrorCode($exception),
                $exception->getMessage(),
            );
        }
    }

    private function directiveLimitErrorCode(DirectiveLimitExceeded $exception): string
    {
        return $exception->family === DirectiveBlockStartParser::FRAMEWORK
            ? 'FRAMEWORK_DIRECTIVE_LIMIT_EXCEEDED'
            : 'MARKDOWN_BLOCK_LIMIT_EXCEEDED';
    }
}
