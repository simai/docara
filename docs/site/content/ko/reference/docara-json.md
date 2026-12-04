---
description: "docara.json의 모든 필드와 설명, 기본값, 자료형, 검증 규칙을 살펴봅니다. 필드 표는 빌드 시 JSON 스키마에서 생성됩니다."
tags: [docara-json, 설정, 필드, 스키마]
---

# docara.json

`docara.json`은 사이트 전체의 설정 파일입니다. 콘텐츠 루트, 기본 경로와 공개 주소, 지원 언어와 언어별 주소 규칙, 문서 버전, 리디렉션 파일, 독자 설정 패널, Framework 잠금 파일과 프로젝트 Smart 컴포넌트의 네임스페이스는 이 파일에서만 지정할 수 있습니다. 여기서 지정한 화면 구성, 메뉴와 읽기 설정은 모든 페이지의 기본값이 됩니다.

## 필드 표 읽는 법

빌드 시 Docara 코드와 JSON 스키마에서 표를 생성하므로 `docara.json`의 모든 필드가 표시됩니다. 설명 아래의 ‘기본값’은 필드를 생략했을 때 적용되는 값입니다. 이 줄이 없으면 필수 필드이거나, 값을 지정해야 해당 기능이 활성화됩니다. ‘기술 정보’에서 자료형, 검증 규칙 및 스키마 내 위치를 확인할 수 있습니다.

화면 구성, 메뉴와 읽기 설정은 `section.json`과 `<page>.page.json`에서도 지정할 수 있습니다. [section.json과 page.json](/ko/reference/section-and-page/)에서 필드를, [사이트·섹션·페이지 설정](/ko/settings/levels-and-inheritance/)에서 상속 규칙을 확인하세요.

## 기본 설정

:::schema_reference {schema=site scope=site fields=schema,version,title,preset,framework_lock,content_root,documentation_version}
:::

## 주소 및 게시

[사이트 주소와 검색 엔진](/ko/settings/site-address/)에서 자세히 알아보세요.

:::schema_reference {schema=site scope=site fields=base_url,site_url,discovery,redirects_file,not_found,page_transforms,portal}
:::

## 언어 및 번역

[다국어 사이트](/ko/authoring/multilingual-site/)에서 언어와 경로 설정을 확인하세요.

:::schema_reference {schema=site scope=site fields=locale,default_locale,authoring_locale,locales,locale_routing,translation_tracking}
:::

## 화면 구성

[브랜드와 테마](/ko/settings/branding-and-theme/) 및 [레이아웃 영역](/ko/settings/layout-and-regions/)을 참고하세요.

:::schema_reference {schema=site scope=site fields=theme,branding,settings,layout,effects}
:::

## 메뉴, 읽기 및 검색

[메뉴와 섹션](/ko/authoring/navigation/), [읽기 설정](/ko/settings/reading/), [검색](/ko/settings/search/) 및 [독자 설정 패널](/ko/settings/reader-preferences/)을 참고하세요.

:::schema_reference {schema=site scope=site fields=navigation,header_navigation,header,reading,search,reader_preferences}
:::

## 예제, 코드 및 확장

:::schema_reference {schema=site scope=site fields=examples,code,documentation_tracking,smart}
:::
