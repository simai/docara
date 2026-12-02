# 컴포넌트

이 장에서는 Docara의 개별 컴포넌트와 지원 문법을 살펴봅니다. Markdown, 인라인 요소, 컨테이너, Framework 컴포넌트, 프로젝트 확장의 차이는 [컴포넌트 모델](/ko/start/component-model/)에서 확인하세요.

## 텍스트와 Markdown

다음 요소는 기본 Markdown 문법으로 작성할 수 있습니다. 자세한 사용법은 [Markdown](/ko/authoring/markdown/) 문서에 있습니다.

| 문법 | 용도 |
| --- | --- |
| [제목과 본문](/ko/authoring/markdown/#제목과-본문) | 제목, 단락, 강조 |
| [링크와 이미지](/ko/authoring/markdown/#링크와-이미지) | 페이지와 외부 사이트 링크, 대체 텍스트가 있는 이미지 |
| [목록과 인용문](/ko/authoring/markdown/#목록과-인용문) | 글머리 기호 목록, 번호 목록, 인용문 |
| [체크리스트와 정의](/ko/authoring/markdown/#체크리스트와-정의-목록) | 체크박스가 있는 작업 목록과 용어 정의 |
| [각주와 출처](/ko/authoring/markdown/#각주와-출처) | 번호가 붙은 각주와 페이지 하단 출처 목록 |
| [표](/ko/authoring/markdown/#표) | 좁은 화면에서 가로로 스크롤할 수 있는 Markdown 표 |

## 콘텐츠 블록

메뉴에서 [콘텐츠 블록](/ko/components/blocks/)을 선택하세요.

| 컴포넌트 | 용도 |
| --- | --- |
| [알림](/ko/components/blocks/alert/) | 본문 옆에 표시하는 참고 사항, 팁 또는 경고 |
| [접이식 블록](/ko/components/blocks/details/) | 독자가 펼쳐 볼 수 있는 추가 설명 |
| [대화형 예제](/ko/components/blocks/example/) | 소스 코드와 함께 표시하는 실행 결과 |
| [단계](/ko/components/blocks/steps/) | 여러 단계로 이루어진 번호 매기기 안내 |
| [탭](/ko/components/blocks/tabs/) | 운영체제별 지침처럼 같은 수준의 여러 선택지 |
| [파일 트리](/ko/components/blocks/tree/) | 프로젝트의 폴더 및 파일 구조 |
| [역링크](/ko/components/blocks/backlinks/) | 현재 페이지로 연결되는 사이트 내 페이지 목록 |

## 코드와 데이터

메뉴에서 [코드와 데이터](/ko/components/code-and-data/)를 선택하세요.

| 컴포넌트 | 용도 |
| --- | --- |
| [코드](/ko/components/code-and-data/code/) | 구문 강조, 복사, 줄 바꿈을 지원하는 코드 블록 |
| [파일에서 가져온 코드](/ko/components/code-and-data/code-from-file/) | 원본 파일을 수정하면 함께 갱신되는 코드 조각 |
| [다이어그램](/ko/components/code-and-data/diagram/) | 본문과 함께 저장하는 Mermaid 다이어그램 |
| [다이어그램 갤러리](/ko/components/code-and-data/diagram-gallery/) | 22가지 Mermaid 다이어그램의 소스와 렌더링 결과 |
| [수식](/ko/components/code-and-data/math/) | TeX 문법으로 작성한 수식 |
| [격리된 HTML](/ko/components/code-and-data/html/) | 별도 프레임에 표시하는 검증된 HTML 마크업 |
| [컴포넌트 레퍼런스](/ko/components/code-and-data/component-reference/) | 컴포넌트 매니페스트에서 읽어 온 속성, 이벤트, 메서드, CSS 변수 |

## 레이아웃

메뉴에서 [레이아웃](/ko/components/layout/)을 선택하세요.

| 컴포넌트 | 용도 |
| --- | --- |
| [카드](/ko/components/layout/card/) | 제목이 있는 짧은 독립 블록 |
| [그리드](/ko/components/layout/grid/) | 가로로 배치하고 휴대전화에서는 세로로 쌓는 카드 목록 |
| [열과 너비](/ko/components/layout/columns/) | 지정한 비율로 나란히 배치하는 열과 본문보다 좁은 블록 |
| [배경 영역](/ko/components/layout/surface/) | 페이지 일부를 전체 너비로 감싸는 장식 영역 |
| [히어로 영역](/ko/components/layout/hero/) | 랜딩 페이지 첫 화면에 배치하는 제목, 설명, 동작 버튼, 이미지 |
| [배경 효과](/ko/components/layout/effects/) | 히어로 영역의 텍스트 뒤에서 이미지 대신 재생되는 애니메이션 |
| [랜딩 페이지 블록](/ko/components/layout/landing-blocks/) | 특징 카드, 결과 미리 보기, 열, 행동 유도 요소 |

## 미디어

메뉴에서 [미디어](/ko/components/images-and-files/)를 선택하세요.

| 컴포넌트 | 용도 |
| --- | --- |
| [일러스트레이션](/ko/components/images-and-files/figure/) | 설명과 가로세로 비율을 지정한 이미지 |
| [이미지와 텍스트](/ko/components/images-and-files/media/) | 이미지 옆에 배치하는 간단한 설명 |
| [외부 콘텐츠 삽입](/ko/components/images-and-files/embed/) | 독자가 동의하면 표시하는 동영상, 지도, 외부 페이지 |
| [다운로드](/ko/components/images-and-files/download/) | 형식, 크기, 체크섬을 표시하는 다운로드 파일 |
| [로고와 참여자](/ko/components/images-and-files/logos/) | 파트너, 제품 또는 참여자의 로고 목록 |

## 인라인 요소와 동작

메뉴에서 [인라인 요소와 동작](/ko/components/inline/)을 선택하세요.

| 컴포넌트 | 용도 |
| --- | --- |
| [배지](/ko/components/inline/badge/) | 본문 안에 표시하는 짧은 상태 또는 버전 레이블 |
| [링크 버튼](/ko/components/inline/button/) | 버튼 모양의 링크 |
| [아이콘](/ko/components/inline/icon/) | 본문에 삽입하는 Material Symbols 아이콘과 전체 아이콘 3,926개 목록 |
| [키보드 입력](/ko/components/inline/kbd/) | 단일 키 또는 키 조합 |

## SIMAI Framework

메뉴에서 [SIMAI Framework](/ko/components/simai-framework/)를 선택하세요.

| 컴포넌트 | 용도 |
| --- | --- |
| [SIMAI Framework의 ui.* 컴포넌트](/ko/components/simai-framework/smart-ui/) | 매개변수를 검증하는 Framework 요소인 버튼 `ui.button`, 알림 `ui.alert` 등 |

각 컴포넌트 페이지에는 출력 예시, 문법, 매개변수, 접근성, 제약 사항이 있습니다. 이 목록에는 문서가 있는 컴포넌트와 Docara가 지원하는 Markdown 문법만 수록했습니다.
