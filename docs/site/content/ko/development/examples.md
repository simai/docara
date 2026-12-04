---
description: "머리글, 메뉴, 영역, 섹션, 페이지 유형, 컴포넌트를 구성하는 방법을 실제 페이지와 복사할 수 있는 소스로 살펴봅니다."
---

# 개발자용 예제

각 예제는 하나의 작업을 보여 줍니다. 데스크톱, 태블릿, 휴대전화에서 실제 빌드 결과를 열고 사용한 파일을 확인할 수 있습니다. 예제 문서의 결제 서비스 Acme Pay는 가상의 제품입니다.

## 머리글과 메뉴

::::grid {columns=2 gap=2}
:::card
### 행동 버튼이 있는 머리글

머리글 오른쪽 검색 옆에 주요 버튼을 둡니다.

[예제 열기](/ko/examples/region-header/)
:::

:::card
### 머리글, 메뉴, 목차

일반 문서 페이지의 각 부분을 살펴봅니다.

[예제 열기](/ko/examples/regions-composed/)
:::

:::card
### 메뉴 아래 도움말

왼쪽 메뉴 아래에 링크가 있는 짧은 안내문을 둡니다.

[예제 열기](/ko/examples/region-sidebar/)
:::
::::

## 페이지 영역

::::grid {columns=2 gap=2}
:::card
### 목차 옆에 표시하는 안내문

본문을 스크롤하는 동안에도 보이는 경고를 표시합니다.

[예제 열기](/ko/examples/region-aside/)
:::

:::card
### 페이지 바닥글

페이지 아래에 회사 소개 한 줄과 링크를 표시합니다.

[예제 열기](/ko/examples/region-footer/)
:::

:::card
### 양쪽 열이 없는 페이지

메뉴와 목차를 숨기고 긴 문서를 전체 너비로 표시합니다.

[예제 열기](/ko/examples/regions-disabled/)
:::
::::

## 섹션과 페이지 설정

::::grid {columns=2 gap=2}
:::card
### 공통 섹션 설정

섹션 공통 설정을 상속하고 한 페이지에서만 너비를 변경합니다.

[예제 열기](/ko/examples/inheritance/)
:::

:::card
### 세 단계의 설정

사이트, 섹션, 페이지 설정을 합치고 페이지에서 필요 없는 설정을 초기화합니다.

[예제 열기](/ko/examples/composition-inheritance/)
:::
::::

## 페이지 유형

::::grid {columns=2 gap=2}
:::card
### 문서 페이지

머리글, 왼쪽 메뉴, 오른쪽 목차를 배치합니다.

[예제 열기](/ko/examples/preset-docs/)
:::

:::card
### 제품 랜딩 페이지

메뉴 없이 첫 화면, 장점 카드, 행동 버튼을 배치합니다.

[예제 열기](/ko/examples/preset-landing/)
:::

:::card
### 템플릿으로 만든 페이지

템플릿 하나에서 설정값으로 머리글 유형을 선택합니다.

[예제 열기](/ko/examples/page-recipe/)
:::
::::

## 컴포넌트

::::grid {columns=2 gap=2}
:::card
### 본문 알림

Markdown 본문에 눈에 띄는 SIMAI Framework 경고를 표시합니다.

[예제 열기](/ko/examples/smart-alert/)
:::

:::card
### 본문 버튼

Markdown 본문에 SIMAI Framework 버튼을 추가합니다.

[예제 열기](/ko/examples/smart-button/)
:::

:::card
### 프로젝트 전용 컴포넌트

사이트 디렉터리에서 설치 명령 생성기와 요금 계산기를 불러옵니다.

[예제 열기](/ko/examples/extensions/)
:::
::::
