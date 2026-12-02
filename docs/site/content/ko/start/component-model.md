# 컴포넌트 구조

문서 페이지는 일반 Markdown으로 작성합니다. 본문의 일부에 독자적인 의미나 매개변수, 상태, 구성 규칙이 필요한 경우에 컴포넌트를 사용합니다. 어느 쪽이든 Markdown과 설정 → Recipe → 완성된 Composition Document → HTML 순서로 빌드됩니다. Docara가 Recipe를 자동 생성하면 SIMAI Framework의 공통 빌더가 페이지 구조를 검사합니다.

Docara는 Markdown을 읽을 때 타입이 지정된 `DocumentIr`를 사용합니다. 완성된 페이지의 영역과 섹션, 블록은 별도의 Composition Document에 기술합니다. 각 빌드 단계는 [아키텍처](/ko/development/architecture/)에서 설명합니다.

## 무엇을 선택할까요?

| 필요한 내용 | 사용할 형식 | 관련 문서 |
| --- | --- | --- |
| 제목, 단락, 링크, 이미지, 목록, 인용문, 코드, 표 | 일반 Markdown | [Markdown](/ko/authoring/markdown/) |
| 문장 안에 들어가는 짧은 배지, 링크 버튼, 아이콘, 키 표시 | Docara 인라인 컴포넌트 | [컴포넌트 카탈로그](/ko/components/) |
| 독립적인 의미가 있는 문서 조각 | Docara 블록 컴포넌트 | [컴포넌트 카탈로그](/ko/components/) |
| 정해진 규칙에 따라 여러 블록 중첩 | Docara 컨테이너 | [Surface](/ko/components/layout/surface/), [그리드](/ko/components/layout/grid/) |
| SIMAI Framework에서 검증한 기존 UI 요소 | Framework Smart 컴포넌트 | [Framework 컴포넌트](/ko/development/smart-components/#새-simai-framework-컴포넌트) |
| 특정 프로젝트에서만 쓰는 컴포넌트 | 프로젝트 Smart 컴포넌트 또는 사이트 셸 확장 | [개발자 SDK](/ko/development/developer-sdk/) |

## 일반 Markdown

기본이자 권장 형식입니다. 제목, 본문, 링크, 이미지, 목록, 인용문, 인라인 코드와 코드 블록, 표, 각주를 작성할 수 있습니다. 페이지에 원시 HTML을 넣으면 `MARKDOWN_RAW_HTML_FORBIDDEN` 오류와 함께 빌드가 중단됩니다. 지원되는 구문은 [컴포넌트 카탈로그](/ko/components/)와 [Markdown 가이드](/ko/authoring/markdown/)에서 확인하세요.

## Docara 인라인 컴포넌트

인라인 컴포넌트는 단락을 나누지 않고 문장 안에 표시됩니다.

```markdown
빌드 상태: :badge[완료]{variant=main scheme=success size=1/2}.
:kbd[⌘] + :kbd[K]를 누르거나 :button[카탈로그 열기]{href=/ko/components/ variant=link}를 선택하세요.
```

`badge`, `button`, `icon`, `kbd`를 지원합니다. 알 수 없는 이름이나 매개변수, 안전하지 않은 값은 HTML을 출력하기 전에 거부됩니다.

## Docara 블록 컴포넌트

블록 컴포넌트는 페이지 문서에서 독립적인 공간을 차지합니다.

```markdown
:::alert {type=warning variant=outlined}
#### 주의

배포하기 전에 설정을 확인하세요.
:::
```

Docara는 `:::` 다음에 오는 이름을 타입이 지정된 컴포넌트 레지스트리에서 찾습니다. 정확한 매개변수와 오류 목록은 해당 컴포넌트의 문서를 참고하세요.

## 컨테이너와 구성

컨테이너에는 명세에 선언된 하위 블록과 슬롯만 넣을 수 있습니다. 컨테이너는 `min_children`, `max_children`, 블록 순서, 중첩 깊이를 검사합니다. `::::`의 콜론 수는 중첩을 표기하는 방법입니다. 블록 유형이나 검사 규칙은 바뀌지 않습니다.

```markdown
::::grid {columns=2 gap=2}
:::card
### 첫 번째 단계

설정을 확인하세요.
:::
:::card
### 두 번째 단계

페이지를 빌드하세요.
:::
::::
```

공통 콘텐츠 영역에는 [Surface](/ko/components/layout/surface/)를 사용하세요. Hero, Showcase, Promo에는 이미 Surface와 같은 스타일이 적용되므로 추가로 감쌀 필요가 없습니다.

## SIMAI Framework

Docara는 소유자의 승인을 받고 여러 호스트 시스템에서 검증한 Smart 컴포넌트의 고정 버전만 허용합니다. HTML을 출력하기 전에 컴포넌트 명세, 보기, 프리셋, 슬롯, 템플릿, 자산과 브라우저 하이드레이션을 검사합니다. `supported` 상태는 명시적으로 승인된 컴포넌트에만 적용됩니다. 비슷한 Framework 컴포넌트도 개별 승인이 필요합니다.

다음 예제에서 하위 `ui.list-item`은 `ui.dropdown`의 `options` 슬롯을 차지합니다. 이 호출을 빌드하려면 사이트의 `simai-framework.lock.json`에 두 컴포넌트가 모두 등록되어 있어야 합니다. 현재 이 사이트의 잠금 파일에는 `ui.button`, `ui.alert`, `ui.badge`, `ui.tag`, `ui.tooltip`, `ui.avatar`, `ui.progress-bar`, `ui.reference-link`, `ui.button-copy`가 들어 있으므로 아래 코드는 예시로만 표시합니다.

```markdown
::::ui.dropdown {label="요금제"}
:::ui.list-item {slot=options type=text value=team label="팀 요금제"}
:::
::::
```

## 프로젝트 컴포넌트

프로젝트는 허용된 디렉터리에 본문용 Smart 컴포넌트와 사이트 셸 확장을 둘 수 있습니다. 설정에서는 허용된 ID를 선택합니다. 콜백 함수, PHP 클래스, 임의의 템플릿 또는 파일 경로는 전달할 수 없습니다. 시험 실행(`dry-run`)은 예상 변경 사항과 입력 파일 해시를 기록합니다. 실제 적용은 이후 계획과 파일이 바뀌지 않았을 때만 진행됩니다.

작업 순서는 [inspect → scaffold → validate → preview → test](/ko/development/developer-sdk/)입니다.

## 매개변수 이름과 의미

의미가 같은 매개변수는 컴포넌트 전체에서 같은 이름을 사용합니다.

| 매개변수 | 의미 |
| --- | --- |
| `type` | 정보, 성공, 경고, 위험 등의 의미 |
| `variant` | 채움, 윤곽선, 테두리 없음 등의 스타일 |
| `scheme` | SIMAI Framework 팔레트의 색상 |
| `layout` | 블록 내부 요소의 배치 |
| `size` | SIMAI Framework 공통 크기 척도에 따른 크기 |
| `ratio` | `너비/높이` 형식의 비율. 예: `16/9` |
| `label` | 스크린 리더용 이름. 화면에 표시되지 않을 수도 있습니다. |
| `title` | 화면에 보이는 제목 |
| `caption` | 설명 문구 |
| `href`, `src` | 각각 링크 주소와 파일 주소 |
| `open` | 처음부터 블록을 열어 둘지 여부 |
| `sync` | 함께 전환되는 블록 그룹 |
| `tone` | 배경색의 톤 |

`caption`과 `sync`는 새 컴포넌트에서 사용할 예약 이름입니다.

## 사용 중단 예정인 매개변수 이름

매개변수 이름을 공통 용어로 통일했습니다. 기존 이름과 값은 당분간 같은 결과를 표시합니다. 빌드는 계속 진행되며 옛 이름의 남은 사용 횟수를 한 줄로 출력합니다. `docara validate page <address>`를 실행하면 각 위치의 줄 번호, 기존 이름, 대체 이름을 확인할 수 있습니다(코드 `MARKDOWN_PARAMETER_DEPRECATED`). 기존 이름은 다음 마이너 버전부터 제거될 수 있습니다.

| 컴포넌트 | 기존 값 | 새 값 |
| --- | --- | --- |
| [배지](/ko/components/inline/badge/), [링크 버튼](/ko/components/inline/button/) | `type` | `variant` |
| [접이식 블록](/ko/components/blocks/details/), [단계](/ko/components/blocks/steps/) | `view` | `layout` |
| [Hero](/ko/components/layout/hero/) | `variant` | `layout` |
| [파일 다운로드](/ko/components/images-and-files/download/) | `name`, `size` | `title`, `file_size` |
| [임베드](/ko/components/images-and-files/embed/) | `title` | `label` |
| [출처가 있는 인용문](/ko/authoring/markdown/) | `url` | `href` |
| 이미지, [Figure](/ko/components/images-and-files/figure/), [미디어](/ko/components/images-and-files/media/), 임베드 | `ratio=16x9` | `ratio=16/9` |
| [로고](/ko/components/images-and-files/logos/) | `tone=normal` | `tone=default` |

Figure, 미디어, 임베드는 모두 `1/1`, `4/3`, `3/2`, `16/9`, `21/9` 비율을 지원합니다.

## 빌드가 중단되는 경우

알 수 없는 컴포넌트나 매개변수, 허용되지 않은 하위 블록이나 슬롯, 잘못된 개수·순서·깊이, 닫히지 않은 `:::`, 네임스페이스 충돌, 해시 불일치는 빌드를 중단시킵니다. `..`나 심볼릭 링크를 통해 프로젝트 디렉터리 밖으로 나가거나 실행 가능한 경로 또는 허용되지 않은 경로를 넘기려는 시도도 거부됩니다. 이 검사는 템플릿 실행 전에 이루어지며 미리보기에서도 같은 기준을 적용합니다.
