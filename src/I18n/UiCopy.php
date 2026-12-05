<?php

declare(strict_types=1);

namespace Simai\Docara\I18n;

final readonly class UiCopy
{
    private const IDS = [
        'shell.skip_to_content',
        'navigation.open',
        'navigation.mobile_title',
        'navigation.primary',
        'navigation.sections',
        'navigation.title',
        'navigation.close',
        'navigation.breadcrumbs',
        'navigation.breadcrumbs_expand',
        'navigation.outline',
        'navigation.outline_close',
        'navigation.previous_next',
        'navigation.previous',
        'navigation.next',
        'navigation.expand',
        'navigation.collapse',
        'navigation.contains_current',
        'language.label',
        'search.open',
        'search.label',
        'search.title',
        'search.close',
        'search.query',
        'search.placeholder',
        'search.idle',
        'search.loading',
        'search.found',
        'search.empty',
        'search.error',
        'search.navigate',
        'search.open_result',
        'search.dismiss',
        'reader.open',
        'reader.close',
        'reader.theme_title',
        'reader.theme_description',
        'reader.theme_system',
        'reader.theme_light',
        'reader.theme_dark',
        'reader.saved',
        'reader.applied_not_saved',
        'reader.restored',
        'redirect.title',
        'redirect.message',
        'redirect.link',
    ];

    /**
     * Docara's optional interface strings with built-in defaults per language.
     * A site's content/<locale>/lang.json overrides any key; a language
     * without its own defaults uses English.
     *
     * @var array<string, array<string, string>>
     */
    private const OPTIONAL_DEFAULTS = [
        'en' => [
            'code.copy' => 'Copy',
            'code.copied' => 'Copied',
            'code.plain' => 'Code',
            'code.wrap' => 'Wrap source lines',
            'code.unwrap' => 'Keep original source lines',
            'code.added' => 'added',
            'code.removed' => 'removed',
            'navigation.repository' => 'Source repository',
            'effects.pause' => 'Pause background animation',
            'effects.play' => 'Play background animation',
            'effects.skip' => 'Skip the scene',
            'examples.example' => 'Example',
            'examples.viewer' => 'Check responsive preview',
            'examples.viewer_exit' => 'Exit responsive preview',
            'examples.viewer_dialog' => 'Responsive example preview',
            'examples.desktop_scroll' => '1280 · 100 % · scroll',
            'examples.desktop_scroll_label' => 'Example 1280 px wide, scrolls sideways',
            'examples.tablet_scroll' => '768 · 100 % · scroll',
            'examples.tablet_scroll_label' => 'Example 768 px wide, scrolls sideways',
            'examples.viewport_group' => 'Preview width',
            'examples.viewport_desktop' => 'Desktop',
            'examples.viewport_tablet' => 'Tablet',
            'examples.viewport_mobile' => 'Mobile',
            'examples.log_title' => 'Example log',
            'examples.log_events' => 'Events',
            'examples.log_console' => 'Console',
            'examples.log_clear' => 'Clear the log',
            'examples.log_collapse' => 'Collapse the log',
            'examples.log_expand' => 'Expand the log',
            'examples.log_events_empty' => 'The example\'s events appear here',
            'examples.log_console_empty' => 'The console is empty',
            'reader.font_size_title' => 'Font size',
            'reader.font_size_description' => 'Changes the size of the whole documentation interface.',
            'reader.font_size_small' => 'Small',
            'reader.font_size_normal' => 'Normal',
            'reader.font_size_large' => 'Large',
            'reader.content_width_title' => 'Page width',
            'reader.content_width_description' => 'Wide uses the full window and does not limit line length.',
            'reader.content_width_normal' => 'Normal',
            'reader.content_width_wide' => 'Wide',
            'reader.density_title' => 'Density',
            'reader.density_description' => 'Compact makes every element one size smaller, so more fits on the screen.',
            'reader.density_normal' => 'Normal',
            'reader.density_compact' => 'Compact',
            'reader.color_title' => 'Colour',
            'reader.color_description' => 'The main colour of the site design.',
            'reader.color_site' => 'Site colour',
            'reader.outline_hide' => 'Hide page contents',
            'reader.outline_show' => 'Show page contents',
            'reader.focus_mode' => 'Reading mode',
            'reader.focus_mode_exit' => 'Exit reading mode (Esc)',
            'reader.reset_all' => 'Reset settings',
            'reader.panel_title' => 'Settings',
        ],
        'ru' => [
            'code.copy' => 'Скопировать',
            'code.copied' => 'Скопировано',
            'code.plain' => 'Код',
            'code.wrap' => 'Переносить длинные строки',
            'code.unwrap' => 'Не переносить длинные строки',
            'code.added' => 'добавлено',
            'code.removed' => 'удалено',
            'navigation.repository' => 'Репозиторий',
            'effects.pause' => 'Остановить фоновую анимацию',
            'effects.play' => 'Запустить фоновую анимацию',
            'effects.skip' => 'Пропустить сцену',
            'examples.example' => 'Пример',
            'examples.viewer' => 'Проверить адаптивность',
            'examples.viewer_exit' => 'Выйти из режима просмотра',
            'examples.viewer_dialog' => 'Адаптивный просмотр примера',
            'examples.desktop_scroll' => '1280 · 100 % · прокрутка',
            'examples.desktop_scroll_label' => 'Пример шириной 1280, прокручивается вбок',
            'examples.tablet_scroll' => '768 · 100 % · прокрутка',
            'examples.tablet_scroll_label' => 'Пример шириной 768, прокручивается вбок',
            'examples.viewport_group' => 'Ширина примера',
            'examples.viewport_desktop' => 'Десктоп',
            'examples.viewport_tablet' => 'Планшет',
            'examples.viewport_mobile' => 'Телефон',
            'examples.log_title' => 'Журнал примера',
            'examples.log_events' => 'События',
            'examples.log_console' => 'Консоль',
            'examples.log_clear' => 'Очистить журнал',
            'examples.log_collapse' => 'Свернуть журнал',
            'examples.log_expand' => 'Развернуть журнал',
            'examples.log_events_empty' => 'Здесь появятся события примера',
            'examples.log_console_empty' => 'Консоль пуста',
            'reader.font_size_title' => 'Размер шрифта',
            'reader.font_size_description' => 'Меняет размер всего интерфейса документации.',
            'reader.font_size_small' => 'Мелкий',
            'reader.font_size_normal' => 'Обычный',
            'reader.font_size_large' => 'Крупный',
            'reader.content_width_title' => 'Ширина страницы',
            'reader.content_width_description' => 'Широкий формат занимает всё окно и не ограничивает длину строк.',
            'reader.content_width_normal' => 'Обычная',
            'reader.content_width_wide' => 'Широкая',
            'reader.density_title' => 'Плотность',
            'reader.density_description' => 'В компактном режиме все элементы на шаг меньше, и на экране помещается больше.',
            'reader.density_normal' => 'Обычная',
            'reader.density_compact' => 'Компактная',
            'reader.color_title' => 'Цвет',
            'reader.color_description' => 'Основной цвет оформления сайта.',
            'reader.color_site' => 'Цвет сайта',
            'reader.outline_hide' => 'Скрыть содержание страницы',
            'reader.outline_show' => 'Показать содержание страницы',
            'reader.focus_mode' => 'Режим чтения',
            'reader.focus_mode_exit' => 'Выйти из режима чтения (Esc)',
            'reader.reset_all' => 'Сбросить настройки',
            'reader.panel_title' => 'Настройки',
        ],
    ];

    /**
     * Strings Docara writes into the generated HTML at build time (they are not
     * sent to the page script). A language without its own strings uses English.
     *
     * @var array<string, array<string, string>>
     */
    private const BUILD_DEFAULTS = [
        'en' => [
            'examples.preview_title' => 'Example result',
            'blocks.diagram' => 'Diagram',
            'blocks.math' => 'Mathematical formula',
            'blocks.html' => 'HTML example',
            'examples.result_label' => 'Result',
            'atlas.empty' => 'The accepted Atlas has no entries for this filter.',
            'atlas.owner' => 'Owner',
            'atlas.namespace' => 'namespace',
            'atlas.origin' => 'origin',
            'atlas.provider' => 'provider',
            'atlas.authoring' => 'authoring',
            'atlas.capabilities' => 'Capabilities',
            'atlas.container' => 'Container',
            'schema.field' => 'Field',
            'schema.description' => 'What it does',
            'schema.default' => 'Default',
            'schema.required' => 'required',
            'schema.details' => 'Technical details',
            'schema.type' => 'Type',
            'schema.scope' => 'Level',
            'schema.validation' => 'Validation',
            'schema.provenance' => 'Schema',
            'schema.description_missing' => 'No description yet.',
            'schema.inherited' => 'inherited',
            'schema.default_inherited' => 'inherited; otherwise {value}',
            'schema.path' => 'Path',
            'schema.key_region' => 'region',
            'schema.key_locale' => 'locale',
            'schema.key_any' => 'key',
            'reference.tag' => 'Tag',
            'reference.summary' => 'Purpose',
            'reference.contract' => 'Contract',
            'reference.contract_version' => '{id}, version {version}',
            'reference.lifecycle' => 'Lifecycle',
            'reference.lifecycle_experimental' => 'experimental: the API may change between releases',
            'reference.lifecycle_stable' => 'stable',
            'reference.section_attributes' => 'Attributes',
            'reference.section_events' => 'Events',
            'reference.section_methods' => 'Methods',
            'reference.section_css' => 'CSS variables',
            'reference.section_accessibility' => 'Accessibility',
            'reference.attribute' => 'Attribute',
            'reference.values' => 'Values',
            'reference.default' => 'Default',
            'reference.description' => 'Description',
            'reference.required' => 'required',
            'reference.empty' => 'empty',
            'reference.event' => 'Event',
            'reference.detail' => 'Data in detail',
            'reference.former_events' => 'Former names, still sent after the current event with the same detail:',
            'reference.method' => 'Method',
            'reference.returns' => 'Returns',
            'reference.variable' => 'Variable',
            'reference.type' => 'Type',
            'reference.role' => 'Role',
            'reference.accessible_name' => 'Accessible name',
            'reference.name_required' => 'required',
            'reference.name_optional' => 'optional',
            'reference.keyboard' => 'Keyboard',
            'reference.focus' => 'Focus',
            'reference.none' => 'Not declared in the manifest.',
            'language.fallback_notice' => 'This page is being translated; the original is shown ({source}).',
            'branding.credit' => 'Made with {docara}',
            'error.not_found.title' => 'Page not found',
            'error.not_found.message' => 'There is no page at this address. It may have moved, or the address has a typo.',
            'error.not_found.home' => 'Go to the home page',
            'error.not_found.search' => 'Search the documentation',
            'set.version' => '{title} {version}',
            'set.build' => '{title}, build {revision}',
            'set.framework_from' => 'For SIMAI Framework {version} and later',
            'set.framework' => 'For SIMAI Framework {range}',
            'set.licence' => 'Licence: {licence}',
            'set.source' => 'Source code',
            'set.history' => 'Version history',
        ],
        'ru' => [
            'examples.preview_title' => 'Результат примера',
            'blocks.diagram' => 'Схема',
            'blocks.math' => 'Математическая формула',
            'blocks.html' => 'Пример HTML',
            'examples.result_label' => 'Результат',
            'atlas.empty' => 'В принятом Atlas нет элементов для этого фильтра.',
            'atlas.owner' => 'Владелец',
            'atlas.namespace' => 'пространство имён',
            'atlas.origin' => 'источник',
            'atlas.provider' => 'поставщик',
            'atlas.authoring' => 'способ подключения',
            'atlas.capabilities' => 'Возможности',
            'atlas.container' => 'Правила вложения',
            'schema.field' => 'Поле',
            'schema.description' => 'Что задаёт',
            'schema.default' => 'По умолчанию',
            'schema.required' => 'обязательное',
            'schema.details' => 'Технические данные',
            'schema.type' => 'Тип',
            'schema.scope' => 'Уровень',
            'schema.validation' => 'Проверка',
            'schema.provenance' => 'Схема',
            'schema.description_missing' => 'Описания пока нет.',
            'schema.inherited' => 'наследуется',
            'schema.default_inherited' => 'наследуется, иначе {value}',
            'schema.path' => 'Путь',
            'schema.key_region' => 'область',
            'schema.key_locale' => 'язык',
            'schema.key_any' => 'ключ',
            'reference.tag' => 'Тег',
            'reference.summary' => 'Назначение',
            'reference.contract' => 'Контракт',
            'reference.contract_version' => '{id}, версия {version}',
            'reference.lifecycle' => 'Жизненный цикл',
            'reference.lifecycle_experimental' => 'экспериментальный: API может меняться между выпусками',
            'reference.lifecycle_stable' => 'стабильный',
            'reference.section_attributes' => 'Атрибуты',
            'reference.section_events' => 'События',
            'reference.section_methods' => 'Методы',
            'reference.section_css' => 'CSS-переменные',
            'reference.section_accessibility' => 'Доступность',
            'reference.attribute' => 'Атрибут',
            'reference.values' => 'Значения',
            'reference.default' => 'По умолчанию',
            'reference.description' => 'Описание',
            'reference.required' => 'обязательный',
            'reference.empty' => 'пусто',
            'reference.event' => 'Событие',
            'reference.detail' => 'Данные в detail',
            'reference.former_events' => 'Прежние имена, которые ещё приходят следом с тем же detail:',
            'reference.method' => 'Метод',
            'reference.returns' => 'Возвращает',
            'reference.variable' => 'Переменная',
            'reference.type' => 'Тип',
            'reference.role' => 'Роль',
            'reference.accessible_name' => 'Доступное имя',
            'reference.name_required' => 'обязательно',
            'reference.name_optional' => 'необязательно',
            'reference.keyboard' => 'Клавиши',
            'reference.focus' => 'Фокус',
            'reference.none' => 'В манифесте не объявлено.',
            'language.fallback_notice' => 'Эта страница переводится; показан оригинал ({source}).',
            'branding.credit' => 'Сделано на {docara}',
            'error.not_found.title' => 'Страница не найдена',
            'error.not_found.message' => 'По этому адресу страницы нет. Возможно, её перенесли или в адресе опечатка.',
            'error.not_found.home' => 'На главную',
            'error.not_found.search' => 'Искать в документации',
            'set.version' => '{title} {version}',
            'set.build' => '{title}, сборка {revision}',
            'set.framework_from' => 'Для SIMAI Framework {version} и новее',
            'set.framework' => 'Для SIMAI Framework {range}',
            'set.licence' => 'Лицензия: {licence}',
            'set.source' => 'Исходный код',
            'set.history' => 'История версий',
        ],
        // Schema tables and the footer credit in more languages; every other
        // build string falls back to English. One block per language, so
        // zh-Hant gets the zh-Hans text until it has its own.
        'zh' => [
            // zh-Hans text by the translation thread.
            'schema.field' => '字段',
            'schema.description' => '说明',
            'schema.default' => '默认值',
            'schema.required' => '必填',
            'schema.details' => '技术详情',
            'schema.type' => '类型',
            'schema.scope' => '层级',
            'schema.validation' => '验证规则',
            'schema.provenance' => '模式定义',
            'schema.description_missing' => '暂无说明。',
            'schema.inherited' => '继承',
            'schema.default_inherited' => '继承；否则使用 {value}',
            'schema.path' => '路径',
            'schema.key_region' => '区域',
            'schema.key_locale' => '语言区域',
            'schema.key_any' => '键',
            'branding.credit' => '使用 {docara} 构建',
        ],
        'es' => [
            // es text by the translation thread.
            'schema.field' => 'Campo',
            'schema.description' => 'Descripción',
            'schema.default' => 'Valor predeterminado',
            'schema.required' => 'Obligatorio',
            'schema.details' => 'Detalles técnicos',
            'schema.type' => 'Tipo',
            'schema.scope' => 'Ámbito',
            'schema.validation' => 'Validación',
            'schema.provenance' => 'Definición del esquema',
            'schema.description_missing' => 'Sin descripción.',
            'schema.inherited' => 'Heredado',
            'schema.default_inherited' => 'Se hereda el valor. En su defecto, se usa {value}',
            'schema.path' => 'Ruta',
            'schema.key_region' => 'Región',
            'schema.key_locale' => 'Configuración regional',
            'schema.key_any' => 'Clave',
            'branding.credit' => 'Creado con {docara}',
        ],
        'pt' => [
            // pt-BR text by the translation thread.
            'schema.field' => 'Campo',
            'schema.description' => 'Descrição',
            'schema.default' => 'Valor padrão',
            'schema.required' => 'Obrigatório',
            'schema.details' => 'Detalhes técnicos',
            'schema.type' => 'Tipo',
            'schema.scope' => 'Escopo',
            'schema.validation' => 'Validação',
            'schema.provenance' => 'Definição do esquema',
            'schema.description_missing' => 'Sem descrição.',
            'schema.inherited' => 'Herdado',
            'schema.default_inherited' => 'Usa o valor herdado ou, na ausência dele, {value}',
            'schema.path' => 'Caminho',
            'schema.key_region' => 'Região',
            'schema.key_locale' => 'Localidade',
            'schema.key_any' => 'Chave',
            'branding.credit' => 'Feito com {docara}',
        ],
        'ja' => [
            // ja text by the translation thread.
            'schema.field' => 'フィールド',
            'schema.description' => '説明',
            'schema.default' => '既定値',
            'schema.required' => '必須',
            'schema.details' => '技術情報',
            'schema.type' => '型',
            'schema.scope' => '適用範囲',
            'schema.validation' => '検証ルール',
            'schema.provenance' => 'スキーマ定義',
            'schema.description_missing' => '説明はありません。',
            'schema.inherited' => '継承',
            'schema.default_inherited' => '値を継承します。継承元に値がない場合は {value} を使用します。',
            'schema.path' => 'パス',
            'schema.key_region' => '地域',
            'schema.key_locale' => 'ロケール',
            'schema.key_any' => 'キー',
            'branding.credit' => '{docara} で作成',
        ],
        'de' => [
            // de text by the translation thread.
            'schema.field' => 'Feld',
            'schema.description' => 'Beschreibung',
            'schema.default' => 'Standardwert',
            'schema.required' => 'Erforderlich',
            'schema.details' => 'Technische Details',
            'schema.type' => 'Typ',
            'schema.scope' => 'Geltungsbereich',
            'schema.validation' => 'Validierung',
            'schema.provenance' => 'Schemadefinition',
            'schema.description_missing' => 'Keine Beschreibung vorhanden.',
            'schema.inherited' => 'Geerbt',
            'schema.default_inherited' => 'Der Wert wird geerbt. Andernfalls gilt {value}.',
            'schema.path' => 'Pfad',
            'schema.key_region' => 'Region',
            'schema.key_locale' => 'Gebietsschema',
            'schema.key_any' => 'Schlüssel',
            'branding.credit' => 'Erstellt mit {docara}',
        ],
        'fr' => [
            // fr text by the translation thread.
            'schema.field' => 'Champ',
            'schema.description' => 'Description',
            'schema.default' => 'Valeur par défaut',
            'schema.required' => 'Obligatoire',
            'schema.details' => 'Détails techniques',
            'schema.type' => 'Type',
            'schema.scope' => 'Portée',
            'schema.validation' => 'Validation',
            'schema.provenance' => 'Définition du schéma',
            'schema.description_missing' => 'Aucune description.',
            'schema.inherited' => 'Hérité',
            'schema.default_inherited' => 'La valeur est héritée. À défaut, la valeur {value} est utilisée.',
            'schema.path' => 'Chemin',
            'schema.key_region' => 'Région',
            'schema.key_locale' => 'Paramètres régionaux',
            'schema.key_any' => 'Clé',
            'branding.credit' => 'Créé avec {docara}',
        ],
        'it' => [
            // it text by the translation thread.
            'schema.field' => 'Campo',
            'schema.description' => 'Descrizione',
            'schema.default' => 'Valore predefinito',
            'schema.required' => 'Obbligatorio',
            'schema.details' => 'Dettagli tecnici',
            'schema.type' => 'Tipo',
            'schema.scope' => 'Ambito',
            'schema.validation' => 'Convalida',
            'schema.provenance' => 'Definizione dello schema',
            'schema.description_missing' => 'Nessuna descrizione disponibile.',
            'schema.inherited' => 'Ereditato',
            'schema.default_inherited' => 'Usa il valore ereditato, se disponibile. Altrimenti usa {value}.',
            'schema.path' => 'Percorso',
            'schema.key_region' => 'Regione',
            'schema.key_locale' => 'Impostazioni locali',
            'schema.key_any' => 'Chiave',
            'branding.credit' => 'Realizzato con {docara}',
        ],
        'ko' => [
            // ko text by the translation thread.
            'schema.field' => '필드',
            'schema.description' => '설명',
            'schema.default' => '기본값',
            'schema.required' => '필수',
            'schema.details' => '기술 세부 정보',
            'schema.type' => '유형',
            'schema.scope' => '적용 범위',
            'schema.validation' => '유효성 검사',
            'schema.provenance' => '스키마 정의',
            'schema.description_missing' => '설명이 없습니다.',
            'schema.inherited' => '상속됨',
            'schema.default_inherited' => '값을 상속합니다. 상속할 값이 없으면 {value}을(를) 사용합니다.',
            'schema.path' => '경로',
            'schema.key_region' => '지역',
            'schema.key_locale' => '로캘',
            'schema.key_any' => '키',
            'branding.credit' => '{docara}로 제작',
        ],
        'ar' => [
            // ar text by the translation thread.
            'schema.field' => 'الحقل',
            'schema.description' => 'الوصف',
            'schema.default' => 'القيمة الافتراضية',
            'schema.required' => 'مطلوب',
            'schema.details' => 'تفاصيل تقنية',
            'schema.type' => 'النوع',
            'schema.scope' => 'النطاق',
            'schema.validation' => 'قواعد التحقق',
            'schema.provenance' => 'تعريف المخطط',
            'schema.description_missing' => 'لا يوجد وصف.',
            'schema.inherited' => 'موروث',
            'schema.default_inherited' => 'تُستخدم القيمة الموروثة إن وُجدت، وإلا فتُستخدم {value}.',
            'schema.path' => 'المسار',
            'schema.key_region' => 'المنطقة',
            'schema.key_locale' => 'الإعدادات المحلية',
            'schema.key_any' => 'المفتاح',
            'branding.credit' => 'أُنشئ باستخدام {docara}',
        ],
    ];

    /** Optional keys that replaced a site-owned key of an earlier release. */
    private const RENAMED_FROM = [
        'reader.panel_title' => 'reader.title',
        'reader.reset_all' => 'reader.reset',
    ];

    /**
     * Build-time strings a site may replace in its own lang.json. They are the
     * ones a reader meets on the page, so a site in a language Docara has no
     * built-in text for can still write them itself. `schema.*` stays out: the
     * `schema` key of lang.json holds the file's own schema id, so a group of
     * that name cannot live beside it. `branding.credit` stays out too, since
     * the branding gate owns it.
     *
     * @var list<string>
     */
    public const OVERRIDABLE_BUILD_IDS = [
        'examples.preview_title',
        'blocks.diagram',
        'blocks.math',
        'blocks.html',
        'atlas.empty',
        'atlas.owner',
        'atlas.namespace',
        'atlas.origin',
        'atlas.provider',
        'atlas.authoring',
        'atlas.capabilities',
        'atlas.container',
        'set.version',
        'set.build',
        'set.framework_from',
        'set.framework',
        'set.licence',
        'set.source',
        'set.history',
        'reference.tag',
        'reference.summary',
        'reference.contract',
        'reference.contract_version',
        'reference.lifecycle',
        'reference.lifecycle_experimental',
        'reference.lifecycle_stable',
        'reference.section_attributes',
        'reference.section_events',
        'reference.section_methods',
        'reference.section_css',
        'reference.section_accessibility',
        'reference.attribute',
        'reference.values',
        'reference.default',
        'reference.description',
        'reference.required',
        'reference.empty',
        'reference.event',
        'reference.detail',
        'reference.former_events',
        'reference.method',
        'reference.returns',
        'reference.variable',
        'reference.type',
        'reference.role',
        'reference.accessible_name',
        'reference.name_required',
        'reference.name_optional',
        'reference.keyboard',
        'reference.focus',
        'reference.none',
    ];

    public function __construct(private Translator $translator) {}

    /**
     * Strings every locale's lang.json (or a fallback locale) must provide;
     * Docara has no built-in text for them.
     *
     * @return list<string>
     */
    public static function requiredIds(): array
    {
        return self::IDS;
    }

    /** @return array<string, array<string, string>> language => id => built-in text */
    public static function optionalDefaultsByLanguage(): array
    {
        return self::OPTIONAL_DEFAULTS;
    }

    /** @return array<string, array<string, string>> language => id => text written at build time */
    public static function buildDefaultsByLanguage(): array
    {
        return self::BUILD_DEFAULTS;
    }

    /** @return array<string, string> */
    public function forLocale(string $locale): array
    {
        $copy = [];
        foreach (self::IDS as $id) {
            $copy[$id] = $this->translator->message($locale, $id);
        }
        $defaults = self::optionalDefaults($locale);
        $ownLanguage = self::hasOwnDefaults($locale);
        foreach ($defaults as $id => $default) {
            // A language without built-in strings keeps the site's own text for
            // a renamed key rather than showing the English default.
            if (! $ownLanguage && isset(self::RENAMED_FROM[$id])) {
                $default = $this->translator->messageOr($locale, self::RENAMED_FROM[$id], $default);
            }
            $copy[$id] = $this->translator->messageOr($locale, $id, $default);
        }

        return $copy;
    }

    private static function hasOwnDefaults(string $locale): bool
    {
        return isset(self::OPTIONAL_DEFAULTS[strtolower(explode('-', str_replace('_', '-', $locale), 2)[0])]);
    }

    /**
     * The build-time strings for a page's language, with the site's own
     * lang.json text where it provides one of OVERRIDABLE_BUILD_IDS.
     *
     * @return array<string, string>
     */
    public function buildCopy(string $locale): array
    {
        $copy = self::buildDefaults($locale);
        foreach (self::OVERRIDABLE_BUILD_IDS as $id) {
            $copy[$id] = $this->translator->messageOr($locale, $id, $copy[$id]);
        }

        return $copy;
    }

    /** @return array<string, string> */
    public static function buildDefaults(string $locale): array
    {
        return array_replace(self::BUILD_DEFAULTS['en'], self::BUILD_DEFAULTS[self::language($locale)] ?? []);
    }

    public static function buildText(string $locale, string $id): string
    {
        return self::buildDefaults($locale)[$id] ?? throw new \InvalidArgumentException("Unknown build string [$id].");
    }

    private static function language(string $locale): string
    {
        return strtolower(explode('-', str_replace('_', '-', $locale), 2)[0]);
    }

    /** @return array<string, string> */
    public static function optionalDefaults(string $locale): array
    {
        $language = strtolower(explode('-', str_replace('_', '-', $locale), 2)[0]);

        return array_replace(self::OPTIONAL_DEFAULTS['en'], self::OPTIONAL_DEFAULTS[$language] ?? []);
    }
}
