---
description: "Актуальность документации: необязательная сверка страниц и примеров с публичным контрактом проекта."
title: "Актуальность документации"
profile: reference
---

# Актуальность документации

Docara может показывать, какие справочные страницы и примеры соответствуют
текущему публичному API проекта. Механизм необязателен: без
`documentation_tracking` сайт работает как прежде.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "sources": [
      {
        "id": "simai-framework",
        "provider": "simai_framework",
        "framework_lock": "simai-framework.lock.json"
      }
    ]
  }
}
```

## Источники

Встроенный provider `simai_framework` получает Core, utilities, обычные и Smart
Components из точного hash-bound контракта закреплённого Framework runtime.
Старый runtime без такого указателя читается через совместимый `rule.json`
adapter и получает предупреждение об ограниченной точности. Для другого проекта используйте
`provider: "contract_json"` и файл схемы `docara.documentation_source.v1`.
В контракт входят только стабильные ключи и публичное поведение; внутреннее
форматирование исходников не влияет на отпечаток.

## Файлы, которые описывает страница

Провайдер `page_sources` подходит любому коду на любом языке: страница сама
перечисляет файлы, которые она описывает, а Docara запоминает SHA-256 их
содержимого при принятии. Изменился любой из файлов — страница получает
статус `changed`, и в отчёте видно, какие именно файлы изменились.

```json
{
  "documentation_tracking": {
    "enabled": true,
    "source_locale": "ru",
    "mode": "report",
    "lock_file": "documentation.lock.json",
    "strict_sections": ["/guide/"],
    "sources": [
      {
        "id": "pages",
        "provider": "page_sources",
        "roots": {"ui-source": "../ui-source"},
        "routes": ["/guide/", "/reference/"]
      }
    ]
  }
}
```

```markdown
---
title: Настройки
sources: [ui-source:src/smart/settings/index.js, ui-source:src/smart/settings/*.scss, docara.json]
---
```

- `roots` — имена папок с кодом: от папки сайта (`../ui-source`) или
  абсолютные. Путь `корень:путь` считается от такой папки, путь без имени
  корня — от папки сайта.
- `routes` — разделы без языкового префикса. Страница основного языка в них
  без `sources` получает статус `unbound`. Без `routes` следят за всеми
  страницами основного языка.
- `sources` объявляет только страница языка `source_locale`; переводы
  следуют за ней через [отслеживание переводов](/ru/authoring/multilingual-site/).
- `*` и `?` разрешены только в последнем сегменте пути: `src/view/*.scss`.
  Шаблон, который не нашёл ни одного файла, и отсутствующий файл дают статус
  `missing`.
- Пути только относительные: абсолютный путь, `..`, `\` и символическая
  ссылка за пределы корня останавливают проверку с ошибкой.
- Хэшируются байты файла как есть: правка комментария или форматирования
  тоже делает страницу `changed`. Перечисляйте самые узкие файлы.

Принятие — тот же план, ключ страницы — её адрес:

```bash
php vendor/bin/docara documentation accept --source=pages --key=/ru/guide/settings/ \
  --review=human_reviewed --dry-run
php vendor/bin/docara documentation accept --apply=<plan-sha256>
```

Страницу без кода исключите с причиной:
`--key=/ru/guide/overview/ --exclude-reason="Обзор без кода" --dry-run`.

### Строгие разделы

`strict_sections` перечисляет разделы без языкового префикса. Страница со
статусом `changed` или `missing` в таком разделе останавливает сборку с
`DOCUMENTATION_STRICT_SECTION_BLOCKED`, а `docara documentation status`
завершается с ненулевым кодом. Статусы `new`, `unverified` и `unbound` и
страницы вне строгих разделов остаются в отчёте и сборку не останавливают.
Без `strict_sections` всё работает только как отчёт.

## Статусы

- `current` — исходник, Markdown и обязательные примеры приняты;
- `new` и `changed` — сущность появилась или её публичный контракт изменился;
- `missing` и `missing_example` — исчезла страница или обязательный пример;
- `unverified` — принятый Markdown или пример отредактирован;
- `orphan` — исходная сущность исчезла;
- `excluded` — документация намеренно не требуется и указана причина;
- `unbound` — страница раздела `page_sources` не объявила `sources`.

Для `page_sources` статус `changed` значит, что изменился хотя бы один из
объявленных файлов (список — в `changed_sources`), а `missing` — что путь не
нашёл файла (список — в `missing_sources`).

Технические конфликты ключей и неоднозначные связи остаются diagnostics. Они не
маскируются редакционным статусом.

## Сверка с выпуском Framework

Необязательный блок `linkage` у источника в `documentation_tracking.sources`
связывает страницы с журналом изменений выпуска SIMAI Framework по стандарту
`simai.linkage`. Поля: `inventory`, `since`, `changes`, `journal`, `usage` и
`brought_up_on`. Команда `docara documentation linkage` показывает, какие
страницы описывают компоненты, изменившиеся с выпуска `since`, с цитатой из
журнала; сборка пишет то же в `build_<environment>.docara/framework-linkage.json`
и не останавливается из-за найденного. Подробности о параметрах — в
[справочнике команд](/ru/reference/cli/).

## Безопасная работа агента

Агент сначала читает `documentation status` и точный `inspect source`, затем
редактирует Markdown и общие примеры, запускает `validate project`, build и
`verify-static`. Принятие выполняется отдельным `documentation accept
--dry-run`; любое изменение входов делает подготовленный план недействительным.
Docara не вызывает ИИ, сеть и не редактирует документацию самостоятельно.

## См. также

- [Профили страниц](/ru/authoring/page-profiles/) — ещё одна необязательная проверка страниц
- [Мультиязычный сайт](/ru/authoring/multilingual-site/) — актуальность переводов
- [Команды CLI](/ru/reference/cli/) — команды `documentation`
