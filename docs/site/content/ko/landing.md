---
noindex: true
---

# 홈페이지 구성

Docara 홈페이지는 제품을 소개하고 문서로 안내합니다. Markdown, Docara의 형식이 지정된 컴포넌트, SIMAI Framework 유틸리티로 구성됩니다.

:::cta
[홈페이지 열기](/ko/)
:::

## 사용한 블록

:::features
- :icon[web]{size=2 container=square variant=tonal scheme=primary} **첫 화면과 시작 버튼.** 가운데 정렬한 첫 화면에서 Docara가 누구를 위한 제품인지 설명하고 빠른 시작으로 안내합니다. 텍스트 뒤에는 스크린샷 대신 배경 효과를 그리므로 언어마다 이미지를 바꿀 필요가 없습니다.
- :icon[code]{size=2 container=square variant=tonal scheme=primary} **코드와 기능 카드.** 짧은 명령 예제로 첫 사이트를 만드는 과정을 보여 줍니다. Material Symbols 아이콘이 있는 카드는 Docara의 특징과 기본 제공 기능을 소개합니다.
- :icon[help]{size=2 container=square variant=tonal scheme=primary} **접이식 질문과 안내 배너.** 질문을 펼치면 도입 전에 궁금한 점을 확인할 수 있습니다. 마지막 블록에서는 다음에 할 일 하나를 제시합니다.
:::

홈페이지에는 글자가 들어간 이미지가 없습니다. 기능 카드의 아이콘은 목록 항목 맨 앞에 쓰는 `:icon[...]` 컴포넌트입니다. 예를 들어 `- :icon[bolt]{size=2 container=square variant=tonal scheme=primary} **제목.** 본문.`이라고 쓰면 아이콘이 이미지처럼 카드 제목 위에 표시됩니다.

홈페이지의 Markdown 원본은 `content/ko/index.md`에 있습니다. 첫 화면과 접이식 질문의 구성은 [첫 화면](/ko/components/layout/hero/)과 [접이식 블록](/ko/components/blocks/details/)을, 배경 애니메이션은 [배경 효과](/ko/components/layout/effects/)를 참조하세요. [랜딩 페이지 블록](/ko/components/layout/landing-blocks/)에서는 `features`, `showcase`, `promo`, `columns`, `cta`를 실제 예제로 확인할 수 있습니다. 전체 목록은 [컴포넌트 참조](/ko/components/)에서 확인하세요.
