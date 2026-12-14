<?php

declare(strict_types=1);

namespace Docara\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Simai\Docara\PortableSite\PortableMarkdownRenderer;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

final class ExampleRuntimeContractTest extends TestCase
{
    public function test_framework_scripts_are_propagated_into_sandboxed_examples(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');

        self::assertStringContainsString("scripts:Array.from(document.querySelectorAll('script[data-docara-framework-asset][src]'))", $shell);
        self::assertStringContainsString('simai.framework.icon_font.ready', $shell);
        self::assertStringNotContainsString('inlineScripts.length>0', $shell);
        self::assertStringContainsString('inlineScripts:', $shell);
        self::assertStringContainsString('portableExampleStyle(script.textContent', $shell);
        self::assertStringContainsString('exampleFontAsset', $shell);
        self::assertStringContainsString('simai.framework.icon_font.css', $shell);
        self::assertStringContainsString('inlineStyles=styles', $shell);
        self::assertStringContainsString('simai.framework.icon_fallback_font.css', $shell);
        self::assertStringContainsString('function exampleDesignTokens()', $shell);
        self::assertStringContainsString('function collectExampleTokenNames(rules,names,declared,widthScoped,inWidth)', $shell);
        self::assertStringContainsString("names=new Set(['--sf-text--size','--sf-text--height'])", $shell);
        self::assertStringContainsString('collectExampleTokenNames(sheet.cssRules,names,declared,widthScoped,', $shell);
        self::assertStringContainsString('designTokens:exampleDesignTokens()', $shell);
        self::assertStringContainsString('rootFontSize:getComputedStyle(document.documentElement).fontSize', $shell);
        self::assertStringContainsString('Array.isArray(data.scripts)?data.scripts:[]', $renderer);
        self::assertStringContainsString('Array.isArray(data.inlineScripts)?data.inlineScripts:[]', $renderer);
        self::assertStringContainsString('Array.isArray(data.inlineStyles)?data.inlineStyles:[]', $renderer);
        self::assertStringContainsString('data-docara-example-framework-inline-style', $renderer);
        self::assertStringContainsString('URL.createObjectURL(new Blob([font.bytes]', $renderer);
        self::assertStringContainsString('data-docara-example-framework-inline-script', $renderer);
        self::assertStringContainsString('script.textContent=content', $renderer);
        self::assertStringContainsString('Promise.all(styleLoads)', $renderer);
        self::assertLessThan(
            strpos($renderer, "var current=Array.from(document.querySelectorAll('link[data-docara-example-framework-style]')"),
            strpos($renderer, "var currentInlineStyles=Array.from(document.querySelectorAll('style[data-docara-example-framework-inline-style]')"),
            'Portable font styles must be installed before external Framework stylesheets can trigger opaque-origin font requests.',
        );
        self::assertStringContainsString('data-docara-example-framework-script', $renderer);
        self::assertStringContainsString('script.async=false', $renderer);
    }

    public function test_the_page_shares_framework_script_text_and_boots_visible_frames_first(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');

        // Script text: read once from the page's cache, sent once per frame document.
        self::assertStringContainsString('function portableExampleScript(src){', $shell);
        self::assertStringContainsString("pageScriptArrived(resolved.href).then(function(){return fetch(resolved.href,{credentials:'same-origin',cache:'force-cache'})})", $shell);
        self::assertStringContainsString('if(resolved.origin!==location.origin)return null;', $shell);
        self::assertStringContainsString("if(performance.getEntriesByName(href,'resource').length){done();return}", $shell);
        self::assertStringContainsString("window.addEventListener('load',done,{once:true});", $shell);
        // The page reads script text when its first frame boots, not at page start; the
        // frame's environment waits for those reads (they come from the page's HTTP cache),
        // and a script that could not be read goes by URL.
        self::assertStringContainsString("if(typeof content==='string'&&content!==''&&fresh('script:'+src))environment.scriptTexts[src]=content;", $shell);
        self::assertStringContainsString('return Promise.all(entries.map(function(entry){return entry?entry.ready:null})).then(function(){', $shell);
        self::assertStringNotContainsString('.forEach(function(script){portableExampleScript(script.src)});', $shell);
        // The stylesheet walk for token names runs once per set of stylesheets.
        self::assertStringContainsString('if(exampleTokenIndex&&exampleTokenIndex.key===key)return exampleTokenIndex;', $shell);
        // A frame without its document yet gets no environment.
        self::assertStringContainsString("if(!frame.hasAttribute('srcdoc'))return;", $shell);
        self::assertStringContainsString('scriptTexts:{},', $shell);

        // Boot queue: at most two example frames boot at once, nearest first; a boot ends on styled or after 4 s.
        self::assertStringContainsString('var near=[],booting=[],bootLimit=2,bootTimeout=4000;', $shell);
        self::assertStringContainsString("if(typeof IntersectionObserver!=='function'){deferred.forEach(load);return}", $shell);
        self::assertStringContainsString('near.sort(function(a,b){return distance(a)-distance(b)});', $shell);
        self::assertStringContainsString('booting.push({frame:frame,timer:setTimeout(release.bind(null,frame),bootTimeout)});', $shell);
        self::assertStringContainsString("if(!event.data||event.data.type!=='docara:example-styled')return;\n      var item=booting.find(", $shell);
        self::assertStringContainsString('if(!entry.isIntersecting){if(index!==-1)near.splice(index,1);free(frame);return}', $shell);
        self::assertStringContainsString('function release(frame){if(free(frame))pump()}', $shell);
        self::assertStringContainsString('if(!boots(frame)){observer.unobserve(frame);load(frame);return}', $shell);
        self::assertStringContainsString("return frame.hasAttribute('data-docara-example-frame')&&!frame.hasAttribute('data-docara-example-page')", $shell);
        self::assertStringContainsString("},{rootMargin:'600px 0px'});", $shell);
    }

    public function test_a_frame_swaps_in_an_optional_text_face_and_is_styled_once_its_text_face_loaded(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');

        self::assertStringContainsString("return exampleIconFace(rule)?rule:rule.replace(/font-display\\s*:\\s*optional/gi,'font-display:swap');", $shell);
        self::assertStringContainsString("Promise.all([stylesApplied,scriptsLoaded]).then(textFontLoaded).then(function(){setTimeout(function(){releaseTransitionHold();parent.postMessage({type:'docara:example-styled'},'*')},50)});", $renderer);
        self::assertSame(1, preg_match('/\n  function portableExampleStyle\(content,baseHref,codepoints,faces\)\{\n.*?\n  \}\n/s', $shell, $style));
        self::assertSame(1, preg_match('/\nfunction textFontLoaded\(\)\{\n.*?\n\}\n/s', $renderer, $font));
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The frame font check runs the functions in Node.js.');

        $script = <<<'JS'
function exampleIconFace(rule){return /font-family\s*:\s*["']?Material (?:Symbols|Icons)/i.test(rule)}
function exampleFaceNeeded(){return true}
function exampleFontAsset(){return Promise.resolve(null)}
globalThis.location={origin:'https://docs.example'};
const loads=[];let mode='fast';
globalThis.document={baseURI:'https://docs.example/',fonts:{load(spec){loads.push(spec);return mode==='fast'?Promise.resolve([1]):new Promise(()=>{})}}};
const body={};
globalThis.getComputedStyle=()=>({fontFamily:'"Inter Variable", "Inter Fallback", system-ui'});
JS;
        $script .= $style[0] . $font[0] . <<<'JS'
const css='@font-face{font-family:"Inter Variable";font-display:optional;src:url(https://cdn.example/a.woff2)}@font-face{font-family:"Material Symbols Outlined";font-display:block;src:url(https://cdn.example/b.woff2)}';
(async()=>{
  const text=(await portableExampleStyle(css,'https://docs.example/',null,'text')).content;
  const t0=Date.now();await textFontLoaded();const fast=Date.now()-t0;
  mode='hang';const t1=Date.now();await textFontLoaded();const capped=Date.now()-t1;
  process.stdout.write(JSON.stringify({text,loads,fast:fast<200,capped:capped>=900&&capped<2000}));
})();
JS;
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame('@font-face{font-family:"Inter Variable";font-display:swap;src:url(https://cdn.example/a.woff2)}', $result['text'], 'In a frame the text face swaps in; the icon face is not sent with the text faces.');
        self::assertSame(['500 1em "Inter Variable", "Inter Fallback", system-ui', '500 1em "Inter Variable", "Inter Fallback", system-ui'], $result['loads']);
        self::assertTrue($result['fast'], 'A loaded face lets the frame report styled at once.');
        self::assertTrue($result['capped'], 'A face that never loads holds the styled report for about a second.');
    }

    public function test_an_icon_font_sent_as_bytes_is_registered_with_document_fonts(): void
    {
        $renderer = (string) file_get_contents(dirname(__DIR__, 2) . '/src/PortableSite/PortableMarkdownRenderer.php');
        self::assertSame(2, substr_count($renderer, "registerIconFaces(content,font);\ncontent=content.split(font.token).join(blobUrl);"));
        self::assertSame(1, preg_match('/\nfunction registerIconFaces\(content,font\)\{\n.*?\n\}\n/s', $renderer, $match));
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The font registration check runs the function in Node.js.');

        $script = <<<'JS'
const added=[];let loads=0;
globalThis.FontFace=class{constructor(family,source,descriptors){this.family=family;this.source=source;this.descriptors=descriptors}load(){loads++;return Promise.resolve(this)}};
globalThis.document={fonts:{add(face){added.push(face)}}};
const registeredIconFaces={};
JS;
        $script .= $match[0] . <<<'JS'
const bytes=new ArrayBuffer(8);
const css='@font-face{font-family:"Inter";src:url(__TEXT__)}@font-face{font-family:"Material Symbols Outlined";font-style:normal;font-weight:400;font-display:block;src:url(__ICON__) format("woff2")}';
registerIconFaces(css,{token:'__ICON__',bytes});
registerIconFaces(css,{token:'__ICON__',bytes});
registerIconFaces(css,{token:'__TEXT__',bytes});
/* The icon runtime carries its fallback face as CSS inside a JavaScript string. */
registerIconFaces('var fallbackCss="@font-face{font-family:\\"Material Symbols Outlined Full\\";font-weight:100 700;src:url(__FULL__)}";',{token:'__FULL__',bytes});
process.stdout.write(JSON.stringify({added:added.map(face=>({family:face.family,bytes:face.source===bytes,descriptors:face.descriptors})),loads}));
JS;
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame([
            ['family' => 'Material Symbols Outlined', 'bytes' => true, 'descriptors' => ['weight' => '400', 'style' => 'normal', 'display' => 'block']],
            ['family' => 'Material Symbols Outlined Full', 'bytes' => true, 'descriptors' => ['weight' => '100 700']],
        ], $result['added'], 'Each icon face is added once from its bytes; a text font is left to its rule.');
        self::assertSame(2, $result['loads']);
    }

    public function test_a_press_outside_a_frame_with_an_open_menu_dismisses_it(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents(dirname(__DIR__, 2) . '/src/PortableSite/PortableMarkdownRenderer.php');

        self::assertStringContainsString("document.addEventListener('pointerdown',function(event){", $shell);
        self::assertStringContainsString("if(!frame.contentWindow||event.target===frame||!exampleFrameState(frame).layers)return;\n        frame.contentWindow.postMessage({type:'docara:example-dismiss'},'*');", $shell);
        self::assertStringContainsString('exampleFrameState(frame).layers=boxes.length;', $shell);
        self::assertStringContainsString("if(event.source===parent&&event.data&&event.data.type==='docara:example-dismiss'){dismissLayers();return}", $renderer);
        self::assertSame(1, preg_match('/\nfunction dismissLayers\(\)\{\n.*?\n\}\n/s', $renderer, $match));
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The dismiss check runs the function in Node.js.');

        $script = <<<'JS'
const hidden=[],closed=[],keys=[];
function popover(name,kind){return{name,popover:kind,open:true,getAttribute(){return kind},hidePopover(){this.open=false;hidden.push(name)}}}
function dialog(name,by){return{name,closedBy:by,open:true,getAttribute(){return by},requestClose(){this.open=false;closed.push(name)}}}
const layers=[popover('auto','auto'),popover('hint','hint'),popover('menu','manual'),popover('toasts','manual')];
/* A notification area pinned to the frame's bottom edge is no menu: it stays open and gets no Escape. */
const layerPlaces=new Map([[layers[3],{pinned:true}]]);
function bottomPinned(){return false}
const dialogs=[dialog('any','any'),dialog('modal','closerequest')];
const focused={dispatchEvent(event){keys.push([event.type,event.key,event.bubbles]);/* Escape closes the top level of the menu: two levels are open */if(keys.length===2)layers[2].open=false}};
globalThis.KeyboardEvent=class{constructor(type,init){this.type=type;Object.assign(this,init)}};
globalThis.document={
  documentElement:{},activeElement:focused,
  querySelectorAll(selector){return selector==='dialog[open]'?dialogs.filter(item=>item.open):layers.filter(item=>item.open)},
};
const body={dispatchEvent(){throw new Error('focused element expected')}};
JS;
        $script .= $match[0] . <<<'JS'
dismissLayers();
const afterManual={hidden:[...hidden],closed:[...closed],keys:[...keys]};
keys.length=0;
dismissLayers();
const keysWhenOnlyAModalIsOpen=keys.length;
dialogs[1].open=false;
dismissLayers();
process.stdout.write(JSON.stringify({afterManual,keysWhenOnlyAModalIsOpen,keysWhenNothingOpen:keys.length}));
JS;
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame(['auto', 'hint'], $result['afterManual']['hidden'], 'Only light-dismiss popovers are hidden.');
        self::assertSame(['any'], $result['afterManual']['closed'], 'Only a dialog that closes on any press is closed.');
        self::assertSame([['keydown', 'Escape', true], ['keydown', 'Escape', true]], $result['afterManual']['keys'], 'A popover left open gets an Escape at the focused element per open level, until it closes.');
        self::assertSame(0, $result['keysWhenOnlyAModalIsOpen'], 'A press on the page never closes a modal dialog.');
        self::assertSame(0, $result['keysWhenNothingOpen']);
    }

    public function test_inline_examples_cannot_submit_a_form_through_the_documentation_page(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');

        self::assertStringContainsString(
            "Array.from(document.querySelectorAll('[data-docara-example-inline-preview]')).forEach(function(root){\n"
            . "    root.addEventListener('submit',function(event){event.preventDefault()},true);",
            $shell,
        );
        self::assertStringContainsString('.docara-prose p:not(:where(.docara-example-inline *))', $css);
        self::assertStringContainsString('.docara-prose sf-button:not(:where(.docara-example-inline *))', $css);
        self::assertStringContainsString('.docara-example-inline{display:flow-root;min-inline-size:0}', $css);
        self::assertStringContainsString('.docara-prose li:not(:where(.docara-example-inline *))', $css);
        self::assertStringContainsString('.docara-prose h2[id]:not(:where(.docara-example-inline *))', $css);
    }

    public function test_framed_examples_take_the_page_typography_with_its_faces_sent_as_bytes(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');

        self::assertStringNotContainsString('Arial', $renderer);
        self::assertStringNotContainsString("root.style.setProperty('--sf-text--family'", $renderer);
        self::assertStringNotContainsString("root.style.setProperty('--sf-heading--family'", $renderer);
        self::assertStringNotContainsString("root.style.setProperty('--sf-display--family'", $renderer);
        self::assertStringContainsString('The frame takes the page\'s font families with the other tokens.', $renderer);

        // The Inter faces live in the Framework foundation stylesheet link (the
        // runtime projection's core.css), which the frame receives as text with
        // its font files as bytes.
        self::assertStringContainsString('link[data-docara-framework-asset][rel="stylesheet"]', $shell);
        self::assertStringContainsString('codepoints=exampleCodepoints(source)', $shell);
        self::assertStringContainsString('portableExampleStylesheet(item.link,codepoints,item.faces)', $shell);
        self::assertStringContainsString('||!exampleFaceNeeded(rule,codepoints))return \'\';', $shell);
        self::assertStringContainsString('function exampleFaceNeeded(rule,codepoints)', $shell);
        self::assertStringContainsString('missing.some(function(token){return rule.indexOf(token)!==-1})?\'\':rule', $shell);
        self::assertStringContainsString("exampleFontAssets[resolved.href]=exampleFontsSettled.then(function(){return fetch(resolved.href,{credentials:'same-origin',cache:'force-cache'})})", $shell);
    }

    public function test_icon_fonts_reach_only_frames_that_show_icons(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');

        // Icons named in the frame's own sources are known at build time.
        self::assertStringContainsString("preg_match('/sf-icon|material-symbols/i', \$authored)", $renderer);
        self::assertStringContainsString('data-docara-example-icons="', $renderer);
        self::assertStringContainsString("(frame.getAttribute('data-docara-example-icons')||'').split(/\\s+/)", $shell);
        // Smart components render theirs later; the frame reports them once.
        self::assertStringContainsString("root.querySelector('sf-icon,.sf-icon,[class*=\"material-symbols\"]')", $renderer);
        self::assertStringContainsString("parent.postMessage({type:'docara:example-icons',icons:icons},'*');", $renderer);
        self::assertStringContainsString("event.data.type!=='docara:example-icons'", $shell);
        self::assertStringContainsString("['outlined','rounded','shape','full','rounded-full','shape-full'].indexOf(token)!==-1", $shell);
        // Icon styles, the icon-ready runtime and icon faces travel only with icons.
        self::assertStringContainsString("var inlineScripts=icons?Array.from(document.querySelectorAll('script[data-docara-framework-asset=\"simai.framework.icon_font.ready\"]:not([src])')):[];", $shell);
        self::assertStringContainsString('var inlineStyles=icons?Array.from(', $shell);
        // A variant icon alone no longer sends a variable variant font: the
        // frame's icon runtime asks for that only for axes no catalogue face draws.
        self::assertStringContainsString("if(state.icons['rounded-full']||state.icons['shape-full']){", $shell);
        self::assertStringNotContainsString('if(state.icons.rounded||state.icons.shape){', $shell);
        self::assertStringContainsString("if(icons&&!subsetStyle&&fresh('icon-faces:'+link.href))", $shell);
        self::assertStringContainsString("return /font-family\\s*:\\s*[\"']?Material (?:Symbols|Icons)/i.test(rule)", $shell);
        self::assertStringContainsString("(faces==='text'&&exampleIconFace(rule))", $shell);
    }

    public function test_the_full_icon_font_reaches_a_frame_only_when_its_icon_runtime_asks(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');
        $planner = (string) file_get_contents($root . '/src/Framework/FrameworkAssetPlanner.php');

        // The subset goes with the first icon; the full font waits for a request.
        self::assertStringContainsString("document.querySelectorAll(state.icons.full?'style[data-docara-framework-asset=\"simai.framework.icon_font.css\"],style[data-docara-framework-asset=\"simai.framework.icon_fallback_font.css\"]':'style[data-docara-framework-asset=\"simai.framework.icon_font.css\"]')", $shell);
        self::assertStringContainsString("if(token==='full'&&!state.icons.outlined){state.icons.outlined=true;changed=true}", $shell);
        // The frame document identifies itself to the Framework icon runtime.
        self::assertStringContainsString("document.documentElement.setAttribute('data-docara-example-frame','');", $renderer);
        // That runtime asks at the moment the page would load the full font.
        self::assertStringContainsString('framed=document.documentElement.hasAttribute("data-docara-example-frame")', $planner);
        self::assertStringContainsString('if(!style&&framed){fallbackPending=requestFrameStyle("simai.framework.icon_fallback_font.css","full")', $planner);
        self::assertStringContainsString('parent.postMessage({type:"docara:example-icons",icons:[token]},"*")', $planner);
    }

    public function test_a_frame_receives_only_the_catalogue_faces_its_icon_runtime_asks_for(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $planner = (string) file_get_contents($root . '/src/Framework/FrameworkAssetPlanner.php');

        // The runtime asks for one face per family, weight and fill it shows.
        self::assertStringContainsString('requestFrameStyle("simai.framework.icon_catalog.css#"+face.id,"face:"+face.id)', $planner);
        // The shell admits only well-formed face tokens.
        self::assertStringContainsString('/^face:((?:outlined|rounded|sharp)-(?:300|400|500)-[01])$/.exec(token)', $shell);
        // The family rules travel with the first icon; each face separately.
        self::assertStringContainsString("inlineStyles.push({key:'simai.framework.icon_catalog.css',content:catalog.replace(catalogFace,'')});", $shell);
        self::assertStringContainsString("inlineStyles.push({key:'simai.framework.icon_catalog.css#'+id,content:rules.join('')});", $shell);
    }

    public function test_frames_receive_each_font_once_from_the_page_cache(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');

        self::assertStringContainsString('document.fonts.ready.catch(function(){})', $shell);
        self::assertStringContainsString("fetch(resolved.href,{credentials:'same-origin',cache:'force-cache'})", $shell);
        self::assertStringContainsString('if(!key||state.sent[key])return false;', $shell);
        self::assertStringContainsString('bootScripts=bootScripts.filter(function(script){return fresh(keyOf(script))});', $shell);
        self::assertStringContainsString("event.data.type!=='docara:example-ready'", $shell);
        self::assertStringContainsString('state.sent=Object.create(null);', $shell);
        self::assertStringContainsString('if(state.generation!==generation)return;', $shell);
        self::assertStringContainsString('state.queue=state.queue.then(docaraAfterPaint).then(function(){', $shell);
        self::assertStringContainsString("parent.postMessage({type:'docara:example-ready'},'*');", $renderer);
    }

    public function test_frame_documents_carry_the_page_language_and_a_title(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');

        self::assertStringContainsString("lang:document.documentElement.lang||''", $shell);
        self::assertStringContainsString("title:frame.getAttribute('title')||''", $shell);
        self::assertStringContainsString("var label=message('examples.example');", $shell);
        self::assertStringContainsString("if(element.tagName==='IFRAME'){element.setAttribute('title',label);return}", $shell);
        self::assertStringContainsString('{document.documentElement.lang=data.lang}', $renderer);
        self::assertStringContainsString('{document.title=data.title}', $renderer);
        self::assertStringContainsString("'<title>' . \$this->escapeHtml(\$label) . '</title>'", $renderer);
    }

    public function test_a_frame_document_starts_in_the_page_language_before_its_scripts_run(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        self::assertSame(1, preg_match('/\n  function docaraFrameSource\(source\)\{\n.*?\n  \}\n/s', $shell, $match));
        self::assertStringContainsString("responsiveFrame.setAttribute('srcdoc',docaraFrameSource(source));", $shell);
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The shell check runs the function in Node.js.');

        $cases = [
            'russian page' => ['ru', '', '<!doctype html><html><head></head><body></body></html>'],
            'own theme frame' => ['ru', '', '<!doctype html><html data-docara-example-own-theme><head></head><body></body></html>'],
            'right to left page' => ['ar', 'rtl', '<!doctype html><html><head></head><body></body></html>'],
            'frame with a language' => ['ru', '', '<!doctype html><html lang="en"><head></head><body></body></html>'],
            'page without a language' => ['', '', '<!doctype html><html><head></head><body></body></html>'],
            'invalid language' => ['"><script>', '', '<!doctype html><html><head></head><body></body></html>'],
        ];
        $script = 'const out={};const cases=' . json_encode($cases, JSON_THROW_ON_ERROR) . ';'
            . 'for(const [name,[lang,dir,source]] of Object.entries(cases)){globalThis.document={documentElement:{lang,dir}};'
            . $match[0] . 'out[name]=docaraFrameSource(source)}'
            . 'process.stdout.write(JSON.stringify(out));';
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame('<!doctype html><html lang="ru"><head></head><body></body></html>', $result['russian page']);
        self::assertSame('<!doctype html><html lang="ru" data-docara-example-own-theme><head></head><body></body></html>', $result['own theme frame']);
        self::assertSame('<!doctype html><html lang="ar" dir="rtl"><head></head><body></body></html>', $result['right to left page']);
        foreach (['frame with a language', 'page without a language', 'invalid language'] as $unchanged) {
            self::assertSame($cases[$unchanged][2], $result[$unchanged], $unchanged);
        }
    }

    public function test_a_frame_takes_the_page_tokens_but_not_the_width_ladder(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        self::assertSame(1, preg_match('/\n  function collectExampleTokenNames\(rules,names,declared,widthScoped,inWidth\)\{\n.*?\n  function exampleDesignTokens\(\)\{\n.*?\n    return tokens;\n  \}\n/s', $shell, $match));
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The shell check runs the function in Node.js.');

        // A stylesheet like the Framework's: colours for every width, a size
        // ladder switched by a width query, a token built from the ladder,
        // a reader setting on the root element and a measured breakout width.
        $script = <<<'JS'
const style=(declarations)=>{const names=Object.keys(declarations);const s={length:names.length,getPropertyValue:(n)=>declarations[n]||''};names.forEach((n,i)=>{s[i]=n});return s};
const computedValues={'--sf-primary':'#0a6cff','--sf-text--height-1':'1.5rem','--sf-ui-1--control-height':'calc(1.5rem + 2 * 0.5rem)','--sf-radius--ui':'0.5rem','--sf-container-breakout--page':'1440px','--sf-text--size':'1rem','--sf-text--height':'1.5'};
const computed=style(computedValues);
const root={style:style({'--sf-radius--ui':'var(--sf-radius-1)','--sf-container-breakout--page':'1440px'})};
globalThis.document={documentElement:root,styleSheets:[{media:{mediaText:''},cssRules:[
  {style:style({'--sf-primary':'#0a6cff','--sf-text--height-1':'1.25rem','--sf-ui-1--control-height':'calc(var(--sf-text--height-1) + 2 * 0.5rem)','--sf-text--size':'1rem','--sf-text--height':'1.5'})},
  {media:{mediaText:'(min-width: 60rem)'},cssRules:[{style:style({'--sf-text--height-1':'1.5rem'})}]}
]}]};
globalThis.getComputedStyle=()=>computed;
JS;
        $script .= $match[0] . 'process.stdout.write(JSON.stringify(exampleDesignTokens()));';
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $tokens = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame([
            '--sf-primary' => '#0a6cff',
            '--sf-radius--ui' => 'var(--sf-radius-1)',
            '--sf-text--height' => '1.5',
            '--sf-text--size' => '1rem',
        ], $tokens);
    }

    public function test_example_height_measures_content_instead_of_its_current_viewport(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents(dirname(__DIR__, 2) . '/src/PortableSite/PortableMarkdownRenderer.php');

        self::assertStringContainsString('scrolling="no"', $renderer);
        self::assertStringContainsString("document.documentElement.style.minHeight='0'", $renderer);
        self::assertStringContainsString("body.style.minHeight='0'", $renderer);
        self::assertStringContainsString("document.documentElement.style.overflow='hidden'", $renderer);
        self::assertStringContainsString("body.style.overflow='hidden'", $renderer);
        self::assertStringContainsString('function applyDesignEnvironment(data)', $renderer);
        self::assertStringContainsString('Object.keys(tokens).sort().slice(0,4096)', $renderer);
        self::assertStringContainsString('contentBottom-contentTop', $renderer);
        self::assertStringNotContainsString('body.scrollHeight,root.scrollHeight', $renderer);
        self::assertStringContainsString("frame.style.blockSize=size+'px'", $shell);
        // An open menu's room hangs over what follows instead of pushing the
        // page down: the frame keeps its flow height in the layout, and a clip
        // path shows only the flow box and the menus.
        self::assertStringContainsString('var extra=Number.isFinite(flow)&&boxes.length?Math.max(0,size-Math.max(32,Math.ceil(flow))):0;', $shell);
        self::assertStringContainsString("frame.style.marginBlockEnd=(-extra)+'px';", $shell);
        self::assertStringContainsString("frame.style.clipPath=\"path('\"+path+\"')\"", $shell);
        self::assertStringContainsString('.docara-example-preview[data-docara-example-overlay]{overflow:visible}', (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css'));
        self::assertStringContainsString("parent.postMessage({type:'docara:example-height',height:height,flow:flow,overlays:overlays},'*')", $renderer);
        self::assertStringContainsString('var drawn=layerRect.bottom+12,reach=drawn,open=false;', $renderer);
        // A menu its positioner squeezed (or flipped above its field) at any
        // width asks for its natural size below the flow, capped at the page's
        // screen height, while the page shows only its drawn box.
        self::assertStringContainsString("layer.style.removeProperty('max-height');size=layer.getBoundingClientRect().height;layer.style.setProperty('max-height',value,priority);", $renderer);
        self::assertStringContainsString('if(natural>layerRect.height+1){var room=Math.max(layerRect.height,Math.min(natural,pageHeight>0?pageHeight:(screen&&screen.availHeight)||layerRect.height));reach=Math.max(reach,flowBottom+room+12)}', $renderer);
        self::assertStringContainsString('Math.ceil(drawn-contentTop)])', $renderer);
        self::assertStringContainsString('if(Number.isFinite(event.data.pageHeight)&&event.data.pageHeight>0)pageHeight=event.data.pageHeight;', $renderer);
        self::assertStringContainsString("Object.assign({type:'docara:example-measure',pageHeight:window.innerHeight},environment)", $shell);
        self::assertStringContainsString("try{open=child.matches(':popover-open,dialog[open]')}catch(error){}if(open)return;", $renderer);
        self::assertStringNotContainsString('Math.min(4096', $shell);
    }

    public function test_a_sheet_docked_to_the_frame_bottom_reports_the_height_of_its_capped_list(): void
    {
        $renderer = (string) file_get_contents(dirname(__DIR__, 2) . '/src/PortableSite/PortableMarkdownRenderer.php');
        self::assertSame(1, preg_match('/\nfunction naturalBlockSize\(layer\)\{.*?return size\}\n/s', $renderer, $match));
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The sheet check runs the function in Node.js.');

        // A Framework phone sheet in a 146 px frame: the sheet is capped at the
        // frame less 24 (122), its list at 94 and scrolls 190; a handle row
        // takes 28. Lifting only the sheet's cap still reads 122.
        $script = <<<'JS'
function element(name,cap,overflow,content){
  const values={},priorities={};
  return{name,overflow,
    style:{getPropertyValue(key){return values[key]||''},getPropertyPriority(key){return priorities[key]||''},setProperty(key,value,priority){values[key]=value;priorities[key]=priority||''},removeProperty(key){delete values[key];delete priorities[key]}},
    capped(){return values['max-block-size']==='none'?Infinity:(values['max-block-size']?parseFloat(values['max-block-size']):cap)},
    content};
}
const list=element('list',94,'auto',()=>190),icon=element('icon',Infinity,'clip',()=>22);
const listHeight=()=>Math.min(list.capped(),list.content());
const sheet=element('sheet',122,'hidden',()=>28+listHeight());
const height=(item)=>item===sheet?Math.min(sheet.capped(),sheet.content()):item===list?listHeight():20;
for(const item of [sheet,list,icon]){
  item.getBoundingClientRect=()=>({height:height(item)});
  Object.defineProperty(item,'clientHeight',{get:()=>height(item)});
  Object.defineProperty(item,'scrollHeight',{get:()=>Math.max(height(item),item.content())});
}
sheet.querySelectorAll=()=>[list,icon];
globalThis.getComputedStyle=(item)=>({overflowY:item.overflow});
let bodyObserver=null;
JS;
        $script .= $match[0] . <<<'JS'
const size=naturalBlockSize(sheet);
process.stdout.write(JSON.stringify({size,after:height(sheet),listCap:list.style.getPropertyValue('max-block-size'),sheetCap:sheet.style.getPropertyValue('max-block-size')}));
JS;
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame(218, $result['size'], 'The sheet reports its handle row and its whole list.');
        self::assertSame(122, $result['after'], 'The caps come back after the measure.');
        self::assertSame('', $result['listCap']);
        self::assertSame('', $result['sheetCap']);
    }

    public function test_example_controls_keep_responsive_viewer_and_soft_wrap_scopes_separate(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $styles = (string) file_get_contents($root . '/resources/portable/declarative-shell.css');

        self::assertStringContainsString("example.dataset.sourceActive=key==='example'?'false':'true'", $shell);
        self::assertStringContainsString("var selected=example.dataset.sourceActive!=='true'", $shell);
        self::assertStringContainsString('viewerButton.hidden=!active&&!selected', $shell);
        self::assertStringNotContainsString('viewerButton.hidden=false', $shell);
        self::assertStringContainsString("wrapButton.hidden=example.dataset.sourceActive!=='true'", $shell);
        self::assertStringContainsString("viewerDialog=document.createElement('dialog')", $shell);
        self::assertStringContainsString('viewerDialog.showModal()', $shell);
        self::assertStringContainsString("viewerDialog.addEventListener('close',restoreViewer)", $shell);
        self::assertStringContainsString("example.dataset.docaraExampleViewerActive='true'", $shell);
        self::assertStringContainsString('var exampleViewportWidths={desktop:1280,tablet:768,mobile:390}', $shell);
        self::assertStringContainsString('sessionStorage.setItem(exampleViewportStorageKey,viewport)', $shell);
        // The desktop width never exceeds the dialog, so a narrow screen does not push the frame past its edge.
        self::assertStringContainsString("previewFrame.style.inlineSize=viewport==='desktop'?'min('+exampleViewportWidths[viewport]+'px, 100%)':exampleViewportWidths[viewport]+'px'", $shell);
        self::assertStringContainsString("document.dispatchEvent(new CustomEvent('docara:example-viewport-change'", $shell);
        self::assertStringContainsString("previewFrame.style.removeProperty('inline-size')", $shell);
        // The viewport switch is the Framework sf-segmented; its labels are the page's words with the width.
        self::assertStringContainsString("var label=message('examples.viewport_'+entry[0])+' · '+exampleViewportWidths[entry[0]]+' px';", $shell);
        // An icon-only choice is named through aria-label.
        self::assertStringContainsString("return {value:entry[0],label:label,'aria-label':label,icon:entry[1],'icon-only':true};", $shell);
        self::assertStringContainsString('viewportControls.hidden=!active||!selected', $shell);
        self::assertStringContainsString("localStorage.setItem(sourceWrapStorageKey,sourceWrapActive?'true':'false')", $shell);
        self::assertStringContainsString("sourceWrapStorageKey='docara.source.wrap'", $shell);
        self::assertStringNotContainsString("message(active?'examples.unwrap':'examples.wrap')", $shell);
        self::assertStringContainsString("document.addEventListener('docara:source-wrap-change'", $shell);
        self::assertStringContainsString('if(text&&text.textContent!==label){text.textContent=label}', $shell);
        self::assertStringContainsString("button.dataset.unwrapIcon||'format_text_overflow'", $shell);
        self::assertStringContainsString('syncSourceWrapIcon(button,active)', $shell);
        self::assertStringContainsString('syncSourceWrapIcon(wrapButton,active)', $shell);
        self::assertStringContainsString("block.dataset.docaraCodeWrapActive=active?'true':'false'", $shell);
        self::assertStringNotContainsString("window.matchMedia('not all and (min-width: 44rem)').matches", $shell);
        self::assertStringContainsString("if(event.target!==viewportSwitch||!event.detail||typeof event.detail.value!=='string')return;\n        setViewport(event.detail.value,true);", $shell);
        self::assertStringNotContainsString('data-docara-example-viewport=', $shell);
        // A fence names its language in its language-* class only; the header keeps it.
        self::assertStringContainsString("/(?:^|\\s)language-([\\w+-]+)/.exec(code.className||'')", $shell);
        self::assertStringContainsString("||(title&&title.textContent.trim())||message('code.plain')", $shell);
        self::assertStringContainsString("return stored==='true';\n    }catch(error){}\n    // A long line scrolls inside its block on every screen", $shell);
        self::assertStringContainsString("var lines=Array.from(code.querySelectorAll('.hljs-ln-code'))", $shell);
        self::assertStringContainsString('[data-docara-example-wrap-active="true"]', $styles);
        self::assertStringContainsString('[data-docara-example-wrap-active="true"] [data-docara-example-panel] .docara-code-scroll code{min-inline-size:0;white-space:pre-wrap;overflow-wrap:anywhere}', $styles);
        self::assertStringContainsString('white-space:pre-wrap', $styles);
        self::assertStringContainsString('.docara-example-viewer-dialog', $styles);
        self::assertStringContainsString('.docara-example-preview[data-docara-example-viewer-active="true"]', $styles);
        // Full-screen examples fill the viewing area, so fixed overlays such as a modal drawer are visible.
        self::assertStringContainsString('iframe[data-docara-example-frame]{flex:0 0 auto;min-block-size:100%;', $styles);
        self::assertStringContainsString('[data-docara-example-viewer]{display:none!important}', $styles);
        self::assertStringNotContainsString('.docara-example-preview__viewport[aria-pressed="true"]', $styles);
        self::assertStringContainsString("button.setAttribute('aria-pressed',active?'true':'false')", $shell);
        // The viewport choice is the sf-segmented value; no viewport button keeps an active class.
        self::assertStringNotContainsString("button.classList.toggle('active',active)", $shell);
        self::assertStringContainsString('.docara-example-preview .docara-example-preview__action:focus:not(:focus-visible)', $styles);
        self::assertStringNotContainsString('.docara-example-preview .docara-example-preview__action:focus,.docara-example-preview .docara-example-preview__action:focus-visible', $styles);
    }

    public function test_a_frame_asks_for_every_framework_script_at_once_and_keeps_their_order(): void
    {
        $renderer = (string) file_get_contents(dirname(__DIR__, 2) . '/src/PortableSite/PortableMarkdownRenderer.php');
        self::assertSame(1, preg_match('/\nfunction loadFrameworkScripts\(sources,texts\)\{\n.*?\n\}\n/s', $renderer, $match));
        self::assertStringContainsString("loadFrameworkScripts(Array.isArray(data.scripts)?data.scripts:[],data.scriptTexts&&typeof data.scriptTexts==='object'?data.scriptTexts:{});", $renderer);
        // Each script used to wait for the one before it to load.
        self::assertStringNotContainsString('scriptQueue', $renderer);
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The frame runtime check runs the function in Node.js.');

        // A document that records what is appended to its head and when: the
        // run is synchronous, so every script must be in the head before any
        // of them could have loaded.
        $script = <<<'JS'
const head=[];let loads=0;
function element(src,existing){return{src,async:true,attributes:{},listeners:{},existing,setAttribute(name,value){this.attributes[name]=value},getAttribute(name){return name in this.attributes?this.attributes[name]:null},addEventListener(type,listener){this.listeners[type]=listener}}}
globalThis.document={
  head:{appendChild(node){head.push(node)}},
  createElement(){return element('',false)},
  querySelectorAll(){return head.filter(node=>'data-docara-example-framework-script' in node.attributes)},
};
const frameworkScriptSources={};
function measureSettled(){loads++}
JS;
        $script .= $match[0] . <<<'JS'
const page=['https://docs.example/_docara/smart-base.js','https://docs.example/_docara/icons.js','https://docs.example/_docara/core.js'];
loadFrameworkScripts(page);
const first=head.map(node=>({src:node.src,async:node.async,marked:'data-docara-example-framework-script' in node.attributes,listens:typeof node.listeners.load==='function'}));
/* A later environment sends the same list and one more script: only the new one is added, after the others. */
loadFrameworkScripts([...page,'https://docs.example/_docara/late.js',42]);
/* The page sends the text of a script it could read: it runs from a blob URL in its place, and is still known by its own URL. */
loadFrameworkScripts([...page,'https://docs.example/_docara/late.js','https://docs.example/_docara/shared.js','https://docs.example/_docara/missing.js'],{'https://docs.example/_docara/shared.js':'window.shared=1','https://docs.example/_docara/core.js':'window.again=1'});
process.stdout.write(JSON.stringify({first,all:head.map(node=>node.src.startsWith('blob:')?'blob':node.src),keys:head.map(node=>node.attributes['data-docara-example-framework-script']),loadsBeforeAnyEvent:loads}));
JS;
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame([
            ['src' => 'https://docs.example/_docara/smart-base.js', 'async' => false, 'marked' => true, 'listens' => true],
            ['src' => 'https://docs.example/_docara/icons.js', 'async' => false, 'marked' => true, 'listens' => true],
            ['src' => 'https://docs.example/_docara/core.js', 'async' => false, 'marked' => true, 'listens' => true],
        ], $result['first'], 'Every script is inserted at once, in the page order, with async=false so it runs in that order.');
        self::assertSame([
            'https://docs.example/_docara/smart-base.js',
            'https://docs.example/_docara/icons.js',
            'https://docs.example/_docara/core.js',
            'https://docs.example/_docara/late.js',
            'blob',
            'https://docs.example/_docara/missing.js',
        ], $result['all'], 'A script with text runs from a blob URL in its place; a script already in the frame is not added again.');
        self::assertSame([
            'https://docs.example/_docara/smart-base.js',
            'https://docs.example/_docara/icons.js',
            'https://docs.example/_docara/core.js',
            'https://docs.example/_docara/late.js',
            'https://docs.example/_docara/shared.js',
            'https://docs.example/_docara/missing.js',
        ], $result['keys']);
        self::assertSame(0, $result['loadsBeforeAnyEvent']);
    }

    public function test_a_frame_holds_transitions_off_until_it_reports_it_is_styled(): void
    {
        // FW-B-9: the frame draws its content before the Framework sheets
        // arrive, so a button's own transition ran from the browser's look.
        $html = (new PortableMarkdownRenderer)->render(
            ":::example\n```html\n<button type=\"button\" class=\"sf-button\">Go</button>\n```\n:::\n",
        );
        self::assertSame(1, preg_match('~data-docara-srcdoc="([^"]*)"~', $html, $frame));
        $document = html_entity_decode($frame[1], ENT_QUOTES | ENT_HTML5);
        $hold = '<style data-docara-example-transition-hold>*,*::before,*::after{transition:none!important}</style>';
        self::assertSame(1, substr_count($document, $hold));
        self::assertLessThan(strpos($document, '</head><body>'), strpos($document, $hold), 'The hold is in the head, before the content draws.');
        self::assertLessThan(strpos($document, '<button type="button" class="sf-button">Go</button>'), strpos($document, $hold));

        // The styled report releases the hold first; an environment without
        // styles releases it at once; a frame that hears none, after 10 s.
        self::assertStringContainsString("setTimeout(function(){releaseTransitionHold();parent.postMessage({type:'docara:example-styled'},'*')},50)", $document);
        self::assertStringContainsString('}else if(!environmentStyled){releaseTransitionHold()}', $document);
        self::assertStringContainsString('setTimeout(function(){if(!environmentStyled)releaseTransitionHold()},10000);', $document);
        self::assertSame(1, preg_match('/\nfunction releaseTransitionHold\(\)\{\n.*?\n\}\n/s', $document, $release));

        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The hold check runs the runtime function in Node.js.');
        $script = <<<'JS'
const steps=[];let present=true;
const hold={remove(){steps.push('remove');present=false}};
const body={get offsetHeight(){steps.push('layout');return 10}};
globalThis.document={querySelector(selector){steps.push('find '+selector);return present?hold:null}};
globalThis.getComputedStyle=(element)=>({get color(){steps.push(element===body?'style body':'style other');return 'rgb(0, 0, 0)'}});
JS;
        $script .= $release[0] . 'releaseTransitionHold();releaseTransitionHold();process.stdout.write(JSON.stringify(steps));';
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();

        self::assertSame([
            'find style[data-docara-example-transition-hold]',
            'style body',
            'layout',
            'remove',
            'find style[data-docara-example-transition-hold]',
        ], json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR), 'The style is read with the hold in place, then the hold goes, once.');
    }

    public function test_a_framed_example_log_posts_events_own_lines_and_console_rows_to_the_page(): void
    {
        $html = (new PortableMarkdownRenderer)->render(
            ":::example {log=\"click sf-button-press\" log_console=true}\n```html\n<button type=\"button\">Go</button>\n```\n```javascript\nconsole.log('ready');\n```\n:::\n",
        );
        self::assertSame(1, preg_match('~data-docara-srcdoc="([^"]*)"~', $html, $frame));
        $document = html_entity_decode($frame[1], ENT_QUOTES | ENT_HTML5);
        self::assertSame(1, preg_match('~<script data-docara-example-log-runtime>(.*?)</script>~s', $document, $runtime));
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The frame log check runs the runtime in Node.js.');

        $script = <<<'JS'
const listeners={},posted=[],printed=[];
globalThis.window=globalThis;
window.addEventListener=(type,listener,capture)=>{listeners[type]={listener,capture}};
globalThis.parent={postMessage(data,origin){posted.push({data,origin})}};
globalThis.console={log(...a){printed.push(['log',a])},info(...a){printed.push(['info',a])},warn(...a){printed.push(['warn',a])},error(...a){printed.push(['error',a])}};
JS;
        $script .= $runtime[1] . <<<'JS'

listeners['sf-button-press'].listener(new CustomEvent('sf-button-press',{detail:{href:'/ru/guide/',target:'x'.repeat(60),count:2,nested:{a:1},extra:true}}));
listeners.click.listener({type:'click',detail:1,target:{nodeType:1,tagName:'BUTTON',textContent:'  Go  '}});
docara.example.log('submit',{name:'plan',value:'pro'});
console.warn('careful',{x:1});
console.error(new Error('broken'));
process.stdout.write(JSON.stringify({captures:Object.values(listeners).map(entry=>entry.capture),posted,printed:printed.map(entry=>entry[0])}));
JS;
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertNotContains(false, $result['captures'], 'Events are heard in the capture phase, before the example can stop them.');
        self::assertSame(['warn', 'error'], $result['printed'], 'The console still prints what the example writes.');
        $rows = array_map(static fn (array $message): array => $message['data'], $result['posted']);
        self::assertSame([
            ['type' => 'docara:example-log', 'tab' => 'events', 'level' => '', 'name' => 'sf-button-press', 'detail' => '{href: "/ru/guide/", target: "' . str_repeat('x', 39) . '…", count: 2, nested: {…}, …}'],
            ['type' => 'docara:example-log', 'tab' => 'events', 'level' => '', 'name' => 'click', 'detail' => '<button> Go'],
            ['type' => 'docara:example-log', 'tab' => 'events', 'level' => '', 'name' => 'submit', 'detail' => '{name: "plan", value: "pro"}'],
            ['type' => 'docara:example-log', 'tab' => 'console', 'level' => 'warn', 'name' => 'warn', 'detail' => 'careful {x: 1}'],
            ['type' => 'docara:example-log', 'tab' => 'console', 'level' => 'error', 'name' => 'error', 'detail' => 'Error: broken'],
        ], $rows);
    }

    public function test_the_page_writes_log_rows_only_from_its_own_example_frames(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');

        self::assertStringContainsString("if(!data||data.type!=='docara:example-log')return;\n      var frame=docaraExampleFrames.find(function(candidate){return candidate.contentWindow===event.source})||null;", $shell);
        self::assertStringContainsString("if(!entry||(data.tab!=='events'&&!(data.tab==='console'&&entry.console)))return;", $shell);
        self::assertStringContainsString("if(['','log','info','warn','error'].indexOf(data.level)===-1||typeof data.name!=='string'", $shell);
        // Row text is set as text, never parsed as markup.
        self::assertStringContainsString('cell.textContent=part[1];', $shell);
        self::assertStringNotContainsString('row.innerHTML', $shell);
        // The page console is wrapped only when an inline example asks for it.
        self::assertStringContainsString("var consoleLogs=exampleLogs.filter(function(entry){return entry.inline&&entry.console});\n    if(!consoleLogs.length)return;", $shell);
        self::assertStringContainsString('api.example.log=function(name,detail,target){', $shell);
    }

    public function test_a_deferred_example_frame_gets_an_absolute_base_so_each_relative_image_is_fetched_once(): void
    {
        $shell = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.js');
        self::assertSame(1, preg_match('/\n    function absoluteBase\(source\)\{\n.*?\n    \}\n/s', $shell, $match));
        self::assertStringContainsString("frame.setAttribute('srcdoc',absoluteBase(docaraFrameSource(source)));", $shell);
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The shell check runs the function in Node.js.');

        $cases = [
            'path base' => ['https://docs.example', '<html><head><title>A</title><base href="/docs/_docara/examples/a/"></head><body><img src="assets/x.jpg"></body></html>'],
            'absolute base' => ['https://docs.example', '<html><head><base href="https://cdn.example/_docara/examples/a/"></head><body></body></html>'],
            'protocol-relative base' => ['https://docs.example', '<html><head><base href="//cdn.example/a/"></head><body></body></html>'],
            'no base in the head' => ['https://docs.example', '<html><head></head><body><base href="/x/"></body></html>'],
            'opaque page origin' => ['null', '<html><head><base href="/docs/_docara/examples/a/"></head><body></body></html>'],
        ];
        $script = $match[0] . 'const cases=' . json_encode($cases, JSON_THROW_ON_ERROR) . ';const out={};'
            . 'for(const [name,[origin,source]] of Object.entries(cases)){globalThis.window={location:{origin}};out[name]=absoluteBase(source)}'
            . 'process.stdout.write(JSON.stringify(out));';
        $process = new Process([$node, '-e', $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame(
            '<html><head><title>A</title><base href="https://docs.example/docs/_docara/examples/a/"></head><body><img src="assets/x.jpg"></body></html>',
            $result['path base'],
        );
        foreach (['absolute base', 'protocol-relative base', 'no base in the head', 'opaque page origin'] as $unchanged) {
            self::assertSame($cases[$unchanged][1], $result[$unchanged], $unchanged);
        }
    }

    public function test_an_inline_frame_takes_the_preview_padding_so_a_shadow_at_its_edge_draws(): void
    {
        $root = dirname(__DIR__, 2);
        $shell = (string) file_get_contents($root . '/resources/portable/declarative-shell.js');
        $renderer = (string) file_get_contents($root . '/src/PortableSite/PortableMarkdownRenderer.php');
        $css = (string) file_get_contents($root . '/resources/portable/declarative-shell.css');
        self::assertSame(1, preg_match('/\n  function exampleInset\(frame\)\{\n.*?\n  \}\n/s', $shell, $match));
        self::assertStringContainsString('inset:exampleInset(frame),', $shell);
        self::assertStringContainsString('if(previewFrame)requestExampleHeight(previewFrame);', $shell);
        self::assertStringContainsString("root.style.setProperty('--docara-example-inset',data.inset)", $renderer);
        self::assertStringContainsString('body{padding:calc(var(--docara-example-inset,0px) + var(--sf-focus--width,2px) + var(--sf-focus--offset,1px)) calc(var(--sf-focus--width,2px) + var(--sf-focus--offset,1px))}', $renderer);
        self::assertStringContainsString('.docara-example-preview__panel[data-docara-example-inset]{padding-block:0}', $css);
        // Only the block padding moves in: an inline inset would make the frame wider than the sample and flip its breakpoints early.
        self::assertStringNotContainsString('[data-docara-example-inset]{padding:0}', $css);
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The inset check runs the function in Node.js.');

        $script = <<<'JS'
            function el(attrs){return{attrs:{...attrs},hasAttribute(n){return n in this.attrs},getAttribute(n){return n in this.attrs?this.attrs[n]:null},setAttribute(n,v){this.attrs[n]=String(v)},removeAttribute(n){delete this.attrs[n]}}}
            globalThis.getComputedStyle=()=>({paddingTop:'19.6px'});
            function frame(attrs,panel,viewer){const f=el(attrs);f.closest=s=>s==='[data-docara-example-panel]'?panel:(viewer?{}:null);return f}
            const out={};
            let panel=el({});out.inline=[exampleInset(frame({},panel)),panel.getAttribute('data-docara-example-inset')];
            out.viewer=[exampleInset(frame({},panel,true)),panel.hasAttribute('data-docara-example-inset')];
            panel=el({});out.waiting=[exampleInset(frame({'data-docara-srcdoc':''},panel)),panel.hasAttribute('data-docara-example-inset')];
            out.responsive=exampleInset(frame({'data-docara-example-responsive-frame':''},el({})));
            out.page=exampleInset(frame({'data-docara-example-page':''},el({})));
            out.nopanel=exampleInset(frame({},null));
            process.stdout.write(JSON.stringify(out));
            JS;
        $process = new Process([$node, '-e', $match[0] . $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame(['20px', '20px'], $result['inline']);
        self::assertSame(['0px', false], $result['viewer']);
        self::assertSame(['0px', false], $result['waiting']);
        self::assertSame('0px', $result['responsive']);
        self::assertSame('0px', $result['page']);
        self::assertSame('0px', $result['nopanel']);
    }

    public function test_the_example_head_keeps_a_third_of_a_step_above_and_below_its_tab_row(): void
    {
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/portable/declarative-shell.css');

        // Inline and in the full-screen viewer alike: the rules do not depend on the viewer state.
        self::assertStringContainsString('.docara-example-preview__header>.sf-tabs-top-container,.docara-example-log__head>.sf-tabs-top-container{--sf-tabs-top-container--padding-inline-start:var(--sf-space-1);--sf-tabs-top-container--padding-inline-end:var(--sf-space-1);--sf-tabs-top-container--padding-top:var(--sf-space-1\/3);--sf-tabs-top-container--padding-bottom:var(--sf-space-1\/3)}', $css);
        // The selected tab's underline drops by the bottom inset, so it stays on the bar's line.
        self::assertStringContainsString('.docara-example-preview__header>.sf-tabs-top-container>.sf-tabs-top .sf-button,.docara-example-log__head>.sf-tabs-top-container>.sf-tabs-top .sf-button{--sf-tabs--line-drop:calc(var(--sf-button--padding-bottom) + var(--sf-space-1\/3))}', $css);
        self::assertStringContainsString('.docara-example-preview__header>.sf-tabs-top-container>.sf-tabs-top .sf-tabs-squeezed>.sf-button,.docara-example-preview__header>.sf-tabs-top-container>.sf-tabs-top .sf-button[data-sf-tabs-squeezed],.docara-example-log__head>.sf-tabs-top-container>.sf-tabs-top .sf-tabs-squeezed>.sf-button,.docara-example-log__head>.sf-tabs-top-container>.sf-tabs-top .sf-button[data-sf-tabs-squeezed]{--sf-tabs--line-drop:var(--sf-space-1\/3)}', $css);
    }

    public function test_page_tokens_enter_the_frame_at_the_lowest_priority(): void
    {
        $renderer = (string) file_get_contents(dirname(__DIR__, 2) . '/src/PortableSite/PortableMarkdownRenderer.php');
        self::assertSame(1, preg_match('/\nfunction applyDesignEnvironment\(data\)\{\n.*?\n\}\n/s', $renderer, $match));
        // Tokens are no longer inline on the root, where nothing in the frame could override them.
        self::assertStringNotContainsString('root.style.setProperty(name,value)', $match[0]);
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The token check runs the function in Node.js.');

        $script = <<<'JS'
            const inline={};
            const head={children:[],get firstChild(){return this.children[0]||null},insertBefore(node,before){this.children.splice(before?this.children.indexOf(before):0,0,node)}};
            globalThis.document={documentElement:{style:{setProperty(n,v){inline[n]=v}}},head,createElement:()=>({id:'',textContent:''}),getElementById:id=>head.children.find(node=>node.id===id)||null};
            globalThis.CSS={escape:name=>name.replace(/[^a-zA-Z0-9_-]/g,c=>'\\'+c)};
            applyDesignEnvironment({designTokens:{'--sf-primary':'#123','--sf-space-1/3':'0.5rem','--sf-bad':'red;}body{color:red','--sf-comment':'1px/*','--other':'1px'},rootFontSize:'18px',inset:'20px'});
            const first=head.children.map(node=>[node.id,node.textContent]);
            applyDesignEnvironment({designTokens:{'--sf-primary':'#456'}});
            process.stdout.write(JSON.stringify({first,second:head.children.map(node=>[node.id,node.textContent]),inline}));
            JS;
        $process = new Process([$node, '-e', $match[0] . $script]);
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);

        // One token rule ahead of every stylesheet: names escaped for the
        // rule's text, values that could leave the rule dropped, one
        // declaration per line.
        self::assertSame([
            ['docara-example-root-font', ':where(html){font-size:18px}'],
            ['docara-example-tokens', ":where(:root){--sf-primary:#123\n;--sf-space-1\\/3:0.5rem}"],
        ], $result['first']);
        // The next update rewrites the same rule.
        self::assertSame([
            ['docara-example-root-font', ':where(html){font-size:18px}'],
            ['docara-example-tokens', ':where(:root){--sf-primary:#456}'],
        ], $result['second']);
        // The preview inset stays on the root as before.
        self::assertSame(['--docara-example-inset' => '20px'], $result['inline']);
    }

    public function test_a_wheel_at_the_edge_of_a_scrolling_part_stays_in_the_frame(): void
    {
        $renderer = (string) file_get_contents(dirname(__DIR__, 2) . '/src/PortableSite/PortableMarkdownRenderer.php');
        self::assertSame(1, preg_match("/\naddEventListener\\('wheel',function\\(event\\)\\{\n.*?\n\\},\\{passive:false\\}\\);\nfunction rootRoom\\(vertical,delta\\)\\{\n.*?\n\\}\n/s", $renderer, $match));
        self::assertStringContainsString("addEventListener('submit',function(event){if(!event.defaultPrevented)event.preventDefault()});", $renderer);
        $node = (new ExecutableFinder)->find('node');
        self::assertIsString($node, 'The wheel check runs the handler in Node.js.');

        $script = <<<'JS'
            function part(overflow,top){return{nodeType:1,overflow,scrollTop:top,scrollHeight:500,clientHeight:100,scrollLeft:0,scrollWidth:100,clientWidth:100}}
            globalThis.getComputedStyle=node=>({overflowY:node.overflow||'visible',overflowX:'visible',direction:'ltr'});
            function wheel(path,deltaY){let prevented=false;handler({deltaX:0,deltaY,shiftKey:false,ctrlKey:false,defaultPrevented:false,composedPath:()=>[...path,body,document.documentElement],preventDefault(){prevented=true}});return prevented}
            const list=part('auto',0),end=part('auto',400),clip=part('hidden',0),text={nodeType:1};
            const fits={nodeType:1,overflow:'auto',scrollTop:0,scrollHeight:100,clientHeight:100};
            process.stdout.write(JSON.stringify({
              inside:wheel([text,list],50),top:wheel([text,list],-50),bottom:wheel([text,end],50),back:wheel([text,end],-50),
              plain:wheel([text],50),fits:wheel([text,fits],50),hidden:wheel([text,clip],50),nearest:wheel([text,list,end],50)
            }));
            JS;
        $run = static function (string $prelude) use ($node, $match, $script): array {
            $process = new Process([$node, '-e', 'let handler;const addEventListener=(type,fn)=>{handler=fn};const body={nodeType:1};' . $prelude . $match[0] . $script]);
            $process->mustRun();

            return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        };

        // Only a wheel that would push a scrolling part past its edge is
        // held; a wheel over anything else scrolls the page.
        $held = ['inside' => false, 'top' => true, 'bottom' => true, 'back' => false, 'plain' => false, 'fits' => false, 'hidden' => false, 'nearest' => false];
        self::assertSame($held, $run('const scrollFrame=false;const document={documentElement:{nodeType:1}};'));
        // In a scrolling example the part's edge hands the wheel to the
        // example's own page while that page can still scroll that way.
        self::assertSame(
            ['inside' => false, 'top' => true, 'bottom' => false, 'back' => false, 'plain' => false, 'fits' => false, 'hidden' => false, 'nearest' => false],
            $run('const scrollFrame=true;const document={documentElement:{nodeType:1},scrollingElement:{scrollTop:0,scrollHeight:900,clientHeight:300,scrollLeft:0,scrollWidth:100,clientWidth:100}};'),
        );
        // At the page's own bottom a part at its bottom holds the wheel
        // again, while a wheel up still hands over to the page.
        self::assertSame(array_replace($held, ['top' => false]), $run('const scrollFrame=true;const document={documentElement:{nodeType:1},scrollingElement:{scrollTop:600,scrollHeight:900,clientHeight:300,scrollLeft:0,scrollWidth:100,clientWidth:100}};'));
    }
}
