---
noindex: true
---

# 유용한 프로젝트 컴포넌트

이 예제들은 사이트의 `smart/` 폴더에 있으므로 Docara 엔진을 수정하지 않고 연결할 수 있습니다. 메뉴에는 표시되지 않으며 [프로젝트 컴포넌트 만들기](/ko/examples/extensions/) 예제에서 열 수 있습니다.

## 설치 명령 생성기

운영체제, 설치 방식, 패키지, 버전 및 옵션을 선택하세요. 컴포넌트는 명령을 만들어 복사할 수 있게 해 줍니다. 파일을 내려받거나 명령을 실행하지 않습니다.

:::project.install-builder
{"view":"ko","title":"설치 명령 만들기","package":"simai/docara","version":"^3.0"}
:::

## 제품 구성 도구

목록에서 기본 요금제를 바꾸고 체크박스로 옵션을 추가하면 브라우저에서 합계를 다시 계산합니다. 이 데모는 데이터를 전송하거나 실제 주문을 만들지 않습니다.

:::project.product-configurator
{"view":"ko","title":"제품 구성 예제","base_price":2500,"team_price":4500,"business_price":8000,"currency":"KRW"}
:::
