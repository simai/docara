---
description: "section.json과 page.json의 모든 필드, 기본값, 자료형과 검증 규칙, 공통 화면 구성 필드 및 페이지 메타데이터 키를 설명합니다."
tags: [section-json, page-json, front-matter, settings, fields]
---

# section.json과 page.json

`section.json`은 해당 섹션의 개요 페이지와 디렉터리 안의 모든 페이지에 적용됩니다. `<page>.page.json`에서는 한 페이지의 설정을 조정하고 `description`과 `slug`도 지정할 수 있습니다. 상속과 초기화 방법은 [사이트·섹션·페이지 설정](/en/settings/levels-and-inheritance/)을 참고하세요.

## 필드 표 읽는 법

이 표는 빌드 시 JSON 스키마에서 생성됩니다. 필드를 생략하면 가장 가까운 상위 디렉터리의 `section.json` 또는 사이트의 `docara.json`에서 설정을 상속합니다. 설명 아래의 ‘기본값’은 어느 단계에서도 값을 지정하지 않았을 때 Docara가 사용하는 값입니다. ‘기술 정보’에는 자료형, 검증 규칙 및 스키마 내 위치가 표시됩니다.

## section.json

### 기본 설정

:::schema_reference {schema=section scope=section fields=schema,version,title,locale,preset}
:::

### 화면 구성

:::schema_reference {schema=section scope=section fields=branding,settings,layout}
:::

### 메뉴, 읽기 및 검색

:::schema_reference {schema=section scope=section fields=navigation,header_navigation,reading,search}
:::

### 예제 및 코드

:::schema_reference {schema=section scope=section fields=examples,code}
:::

## page.json

### 기본 설정

:::schema_reference {schema=page scope=page fields=schema,version,title,description,slug,locale,preset}
:::

### 화면 구성

:::schema_reference {schema=page scope=page fields=branding,settings,layout}
:::

### 메뉴, 읽기 및 검색

:::schema_reference {schema=page scope=page fields=navigation,header_navigation,reading,search}
:::

### 예제 및 코드

:::schema_reference {schema=page scope=page fields=examples,code}
:::

## 공통 화면 구성 필드

다음 설정은 사이트, 섹션, 페이지에서 같은 구조를 사용합니다. 이 표는 `presentation.schema.json`에서 생성됩니다.

:::schema_reference {schema=presentation scope=shared}
:::

## Markdown 메타데이터

Markdown 페이지 맨 앞의 메타데이터 블록(front matter)에는 `title`, `description`, `tags`, `draft`, `noindex`, `translation_key`, `profile`, `composition_recipe`만 사용할 수 있습니다. 각 키의 역할은 [Markdown 페이지 메타데이터](/en/authoring/markdown/#page-metadata)를 참고하세요.
