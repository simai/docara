:::hero {space=6 layout=centered padding=2xl effect=text-flow}
# Markdown으로 만드는 문서 사이트

Docara는 Markdown 파일로 메뉴와 검색 기능을 갖춘 다국어 정적 사이트를 만들고 게시 전에 링크를 검사합니다. 완성된 사이트는 GitHub Pages를 비롯한 모든 웹 호스팅 서비스에 배포할 수 있습니다.

[시작하기](/ko/start/quick-start/)

[문서 보기](/ko/start/)
:::

::::grid {space=7 columns=3 gap=4}
:::card
### 코드처럼 관리하는 문서

```markdown
# 빠른 시작
패키지를 설치하고 사이트를 만드세요.

1. composer require simai/docara
2. docara init .
```

문서는 프로젝트와 함께 저장하는 일반 Markdown 파일입니다. 파일을 수정하면 페이지가 바뀝니다. GitHub에서 변경 이력을 확인하고 풀 리퀘스트로 수정 사항을 검토할 수 있습니다.
:::

:::card
### 바로 배포할 수 있는 정적 사이트

:icon[check_circle]{scheme=success} 사이트 빌드\
:icon[check_circle]{scheme=success} 링크와 검색 기능 검사\
:icon[check_circle]{scheme=success} GitHub Pages에 배포

GitHub에서 직접 사이트를 빌드한 뒤 GitHub Pages나 원하는 호스팅 서비스에 배포하세요. 빌드 결과는 정적 파일이므로 별도의 애플리케이션 서버나 데이터베이스 없이 빠르게 제공할 수 있습니다. GitHub Pages에서는 무료로 호스팅할 수 있습니다.
:::

:::card
### 다양한 페이지 구성 블록

:badge[단계]{size=1} :badge[카드]{size=1} :badge[탭]{size=1} :badge[다이어그램]{size=1} :badge[표]{size=1}
:badge[알림]{size=1} :badge[히어로 영역]{size=1} :badge[열]{size=1} :badge[예제]{size=1}

블록을 조합해 참조 문서, 사용 안내서, 랜딩 페이지를 만드세요.
:::
::::

## 작성부터 배포까지

::::grid {columns=3 gap=4}
:::card
### 1. Markdown으로 작성하기

```markdown
## 설치
터미널에서 다음 명령을 실행하세요.
`composer require simai/docara`
```

페이지 하나가 `docs/` 폴더의 파일 하나에 해당합니다. 블록도 Markdown으로 작성합니다. 예를 들면 `:::steps`, `:::tabs`, `:::card`가 있습니다.
:::

:::card
### 2. GitHub에 변경 사항 보내기

```bash
git commit -m "설치 안내 페이지 추가"
git push
```

코드와 마찬가지로 `git push`를 실행하거나 풀 리퀘스트를 여세요.
:::

:::card
### 3. 사이트 자동 업데이트

```text
✓ 빌드   ✓ 검사   ✓ GitHub Pages
```

GitHub Actions가 사이트를 빌드하고 검사한 뒤 GitHub Pages에 배포합니다. 검사에 실패하면 기존 사이트를 계속 제공합니다.
:::
::::

:::container {width=full space=7}
바로 사용할 수 있는 GitHub Actions 워크플로 파일은 [CI에서 빌드하기](/ko/build/ci/)에서 확인하세요.
:::

## 페이지를 구성하는 블록

아래 예제는 직접 조작할 수 있습니다. 탭을 전환하면 각 예제를 만드는 데 사용한 Markdown을 확인할 수 있습니다.

:::::tabs
### 단계

::::example
```markdown
:::steps {current=2}
1. 프로젝트를 만드세요.
2. 페이지를 추가하세요.
3. 사이트를 게시하세요.
:::
```
::::

### 카드

::::example
```markdown
::::grid {columns=3}
:::card
#### Markdown

제목과 목록을 포함한 일반 텍스트로 페이지를 작성합니다.
:::

:::card
#### JSON

사이트, 섹션, 페이지를 설정합니다.
:::

:::card
#### PHP

하나의 Composer 패키지로 빌드와 검사를 실행합니다.
:::
::::
```
::::

### 탭

::::example
````markdown
:::tabs
### Composer
```bash
composer require simai/docara:^3.0
```
### 압축 파일
압축 파일을 내려받아 빈 디렉터리에 압축을 푸세요.
### 결과
완성된 사이트는 빌드 디렉터리에 생성됩니다.
:::
````
::::

### 코드

::::example
`````markdown
````php {title="config/site.php" highlight=3 numbers}
return [
    'name' => 'Docara',
    'locale' => 'ko',
];
````
`````
::::

### 터미널

::::example
`````markdown
````bash {layout=terminal}
composer require simai/docara:^3.0
php vendor/bin/docara init .
php vendor/bin/docara build production
````
`````
::::

### 파일 트리

::::example
```markdown
:::tree
- content
  - ko
    - index.md
    - section.json
  - assets
    - logo.svg
- docara.json
:::
```
::::

### 다이어그램

::::example
```markdown
:::diagram {title="문서 페이지 게시 과정" label="Markdown 초안으로 사이트를 빌드합니다. 검사를 통과하면 페이지를 게시하고, 실패하면 오류를 수정한 뒤 다시 빌드합니다."}
flowchart LR
  draft[Markdown 초안] --> build(사이트 빌드)
  build --> check{검사를 통과했나요?}
  check -->|예| publish[게시]
  check -->|아니요| fix[오류 수정]
  fix --> build
:::
```
::::

### 접을 수 있는 블록

::::example
```markdown
:::details
#### 빌드가 중단되면 어떻게 하나요?

Docara가 오류 코드와 파일명, 수정할 내용을 표시합니다. 해당 파일을 수정한 뒤 빌드를 다시 실행하세요.
:::
```
::::

### 알림

::::example
```markdown
:::alert {type=info}
#### 참고 사항

평소처럼 작업을 계속하세요.
:::
```
::::
:::::

## 팀과 대규모 프로젝트를 위한 기능

::::grid {space=7 columns=3 gap=2}
:::card
:icon[translate]{size=2 container=square variant=tonal scheme=primary}

#### [다국어 문서](/ko/authoring/multilingual-site/)

언어별로 별도의 폴더를 사용합니다. Docara가 원문 변경 후 갱신되지 않은 번역을 찾아주며, 최신 번역만 게시하도록 설정할 수 있습니다.
:::

:::card
:icon[search]{size=2 container=square variant=tonal scheme=primary}

#### [서버 없이 검색하기](/ko/settings/search/)

사이트를 빌드할 때 검색 색인도 함께 생성됩니다. 검색은 독자의 브라우저에서 실행되며 검색어는 외부로 전송되지 않습니다.
:::

:::card
:icon[dark_mode]{size=2 container=square variant=tonal scheme=primary}

#### [읽기 환경 설정](/ko/settings/reader-preferences/)

독자가 직접 밝은 테마와 어두운 테마, 글자 크기, 본문 너비를 선택할 수 있습니다.
:::

:::card
:icon[fact_check]{size=2 container=square variant=tonal scheme=primary}

#### [배포 전 검사](/ko/build/verify/)

Docara는 게시 전에 링크와 파일, 검색 기능을 검사합니다. 문제가 발견되면 배포를 중단합니다.
:::

:::card
:icon[package_2]{size=2 container=square variant=tonal scheme=primary}

#### [Composer로 업데이트하기](/ko/build/update/)

`simai/docara`는 일반 PHP 패키지이며 버전은 `composer.lock`에 고정됩니다. 명령 하나로 업데이트할 수 있고, 실패하면 이전 버전으로 자동 복구됩니다.
:::

:::card
:icon[menu_book]{size=2 container=square variant=tonal scheme=primary}

#### [문서 살펴보기](/ko/start/)

각 블록의 작동 예제와 모든 설정, 빌드 및 배포 방법을 확인할 수 있습니다.
:::
::::

## AI 에이전트로 문서 작업하기

Docara는 AI 없이도 사용할 수 있습니다. Claude Code나 Codex를 사용한다면 Docara 스킬을 연결해 보세요. 에이전트가 사이트의 블록과 작성 규칙을 따르고 빌드를 실행해 결과를 검증합니다.

::::grid {columns=3 gap=2}
:::card
:icon[language]{size=2 container=square variant=tonal scheme=primary}

#### 페이지 번역

에이전트가 번역하면 Docara가 페이지 구조와 원문 대비 최신 여부를 검사합니다.
:::

:::card
:icon[drive_file_move]{size=2 container=square variant=tonal scheme=primary}

#### 기존 자료 가져오기

README와 `docs/` 폴더의 문서, 메모를 메뉴와 검색 기능이 있는 Docara 페이지로 구성합니다.
:::

:::card
:icon[edit_note]{size=2 container=square variant=tonal scheme=primary}

#### 설명을 바탕으로 페이지 만들기

“운영체제별 탭이 있는 설치 안내 페이지를 추가해 줘”라고 요청하면 에이전트가 기존 블록을 조합해 페이지를 만듭니다.
:::
::::

:::container {width=full space=7}
[스킬 연결 방법](/ko/start/ai-agent/)을 확인하세요. 에이전트가 사이트를 빌드하고 검사하며, 배포 여부는 직접 결정합니다.
:::

## 자주 묻는 질문

:::details {layout=lines}
### 서버와 데이터베이스가 필요한가요?

완성된 사이트는 HTML, CSS, JavaScript로 구성된 정적 파일입니다. PHP 8.2 이상, Composer, Node.js 20 이상은 빌드를 실행하는 로컬 컴퓨터나 GitHub Actions 환경에만 필요합니다.
:::

:::details {layout=lines}
### 문서 사이트 외에 다른 페이지도 만들 수 있나요?

같은 블록으로 랜딩 페이지, 제품 소개 페이지, 예제 모음을 만들 수 있습니다. 홈페이지에는 `landing` 프리셋을 사용할 수 있습니다.
:::

:::details {layout=lines}
### Docara는 어떻게 업데이트하나요?

`php vendor/bin/docara upgrade`를 실행하세요. Docara가 별도 폴더에서 새 버전으로 사이트를 빌드하고 검사합니다. 성공해야 기존 버전을 교체하므로 오류가 발생해도 현재 사이트는 그대로 유지됩니다.
:::

:::details {layout=lines}
### AI를 반드시 사용해야 하나요?

일반 명령을 실행하고 파일을 직접 편집하는 것만으로 모든 작업을 할 수 있습니다. AI 에이전트용 스킬은 선택 사항입니다.
:::

:::details {space=7 layout=lines}
### Docara는 VitePress나 Docusaurus와 어떻게 다른가요?

Docara는 일반 PHP 패키지처럼 Composer로 설치합니다. npm으로 설치하는 VitePress나 Docusaurus와 달리, 검색과 배포 전 링크 검사, 번역 상태 관리 기능을 패키지에 포함합니다.
:::

:::surface {width=full tone=muted padding=xl space=0}
## 요청 한 줄이나 명령 세 개로 시작하기

에이전트에게 사이트 생성을 맡기거나 Docara를 직접 설치하세요. 로컬 컴퓨터와 GitHub Actions에서 사이트를 빌드할 수 있습니다.

:button[에이전트로 시작하기]{href=/ko/start/ai-agent/} :button[빠른 시작]{href=/ko/start/quick-start/ variant=outline scheme=on-surface}
:::
