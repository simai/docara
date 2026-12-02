---
description: "Docara 사이트의 설정 단계와 주소, SEO와 GEO, 브랜드, 테마, 레이아웃, 검색, 읽기 환경을 구성하고 결과를 확인하는 방법입니다."
tags: [설정, 사이트-설정, 구성, docara-json]
---

# 사이트 설정

Docara 설정은 스키마로 검증되는 JSON 파일에 작성합니다. 사이트는 `docara.json`, 섹션은 `section.json`, 개별 페이지는 `<page>.page.json`에서 설정합니다. 변경할 항목에 맞는 파일을 수정하고 페이지에 최종 적용된 설정을 확인하세요.

## 설정 항목

- [사이트, 섹션, 페이지](/ko/settings/levels-and-inheritance/) — 단계별 설정, 상속, 초기화, 값의 출처
- [사이트 주소와 검색 엔진](/ko/settings/site-address/) — `base_url`, `site_url`, `sitemap.xml`, `robots.txt`, `llms.txt`
- [SEO와 GEO](/ko/settings/seo-and-geo/) — 검색 엔진과 AI 도우미가 사이트를 찾는 방식과 배포 전 설정 및 확인 사항
- [브랜드와 테마](/ko/settings/branding-and-theme/) — 로고, 이름, 파비콘, 색상, 밝은 테마와 어두운 테마
- [레이아웃 영역](/ko/settings/layout-and-regions/) — 페이지 유형과 너비, 스크롤 막대, 머리글, 메뉴, 목차, 바닥글
- [검색](/ko/settings/search/) — 색인, 페이지 제외, 동의어
- [읽기 탐색](/ko/settings/reading/) — 탐색 경로, 목차, 이전·다음 페이지 링크
- [독자 설정 패널](/ko/settings/reader-preferences/) — 독자가 고르는 테마, 글꼴 크기, 본문 너비

언어와 번역은 [다국어 사이트](/ko/authoring/multilingual-site/)에서, 메뉴 구성은 [메뉴와 섹션](/ko/authoring/navigation/)에서 설명합니다. 필드의 자료형과 기본값은 [docara.json](/ko/reference/docara-json/), [section.json과 page.json](/ko/reference/section-and-page/) 참조에서 확인하세요.

## 설정 변경 절차

1. 참조에서 필드를 찾아 어느 단계에서 지정할 수 있는지 확인합니다.
2. 스키마가 허용하는 위치에서 `docara.json`, 가장 가까운 `section.json`, 페이지 설정 파일 또는 Markdown 메타데이터를 수정합니다.
3. `docara doctor`, 단일 페이지 빌드 `build --page`, `verify-static`을 실행합니다. 공통 구조가 바뀌었다면 전체를 빌드합니다.
4. 예상과 다른 값이 적용되면 [페이지 구성 계획](/ko/settings/levels-and-inheritance/)에서 값의 출처를 확인합니다.
