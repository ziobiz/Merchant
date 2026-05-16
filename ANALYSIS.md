# ICOPAY 가맹점·대리점 온라인 가입 사이트 — 코드베이스 분석

> 작성일: 2026-05-16  
> 목적: 현행 시스템 파악 및 **다국어(i18n) 지원** 개발을 위한 기술 분석

---

## 1. 프로젝트 개요

| 항목 | 내용 |
|------|------|
| 서비스 | ICOPAY 가맹점·대리점 **온라인 가입·정보 조회** |
| 기술 스택 | PHP (레거시), MySQL, jQuery, 세션 기반 인증 |
| 배포 구조 | 웹 문서 루트 직접 서빙 (`www/` → 루트로 이전) |
| 외부 연동 | REST API (`api/mallApi/*`), 이더리움/토큰 지갑, SMS, Daum 주소 API |
| 관리자 | `adm/admin/*` (회원 승인, 수수료, 정산 등) |

### 가입 유형 (C_DIV)

| 페이지 | `div` (hidden) | 화면 제목 | 상위 업체 조건 (`api_signup.php`) |
|--------|--------------|-----------|-----------------------------------|
| `join.php` | `4` | 대리점 등록 | 상위 `C_DIV = 3` (지사) |
| `join2.php` | `5` | 가맹점 등록 | 상위 `C_DIV = 4` (대리점) |
| `join3.php` | `6` | 간편결제 가맹점 등록 | 상위 대리점 검색 |

가입 완료 시 `C_STATE = 0` (승인 대기)로 저장되며, 관리자 승인 후 서비스 이용이 가능한 구조로 보입니다.

---

## 2. 디렉터리 구조

```
/
├── index.php          → login.php 리다이렉트
├── login.php / logok.php / logout.php
├── join.php / join2.php / join3.php   # 온라인 가입 폼
├── com.php            # 루트 공통 (언어·DB bootstrap)
├── head.php / top.php
├── main/              # 로그인 후 마이페이지 (내 정보)
├── sub/               # 공지 등
├── api/mallApi/       # JSON API (가입·로그인·잔액 등)
├── adm/admin/         # 백오피스
├── include/           # com.php, set_lang_*.php, 로그인 체크
├── lib/               # DB 클래스, config, common.js
├── castle-php/        # 웹 방화벽 (CASTLE)
├── css/ js/ img/ fonts/
└── upload/            # 업로드 파일
```

---

## 3. 핵심 사용자 플로우

```mermaid
flowchart TD
    A[index.php] --> B[login.php]
    B --> C[logok.php]
    C --> D[main/main.php]
    E[join.php div=4] --> F[lib/common.js signup]
    G[join2.php div=5] --> F
    H[join3.php div=6] --> F
    F --> I[api/mallApi/api_signup.php]
    I --> J[(cust_member)]
    J --> K[관리자 승인 adm/admin]
    K --> D
```

### 3.1 가입 API (`api/mallApi/api_signup.php`)

- **입력**: 업체정보(`C_ANAME`, `C_ATEL`, `C_ADIV`, `C_AREG`), 주소, 대표자, ID/PW, 상위 코드(`C_C_CODE`), `motion div`
- **검증**: 중복 ID/전화, 상위 업체 `C_DIV` 일치, `deId` = `store_key`
- **저장**: `cust_member` + `userinfo`, 수수료(`C_FEE`)는 `su_info`에서 조회
- **알림**: 승인 대기 메일 (대리점/가맹점 제목 분기)

### 3.2 로그인 후 (`main/main.php`)

- `include/login_check.php` 세션 검사
- `api_get_balance`로 회원 정보 JSON 조회
- `C_DIV == 4` → 대리점, 그 외 → 가맹점 표시 (**하드코딩 한글**)

---

## 4. 다국어(i18n) 현황

### 4.1 이미 존재하는 인프라

| 파일 | 언어 |
|------|------|
| `include/set_lang_kr.php` | 한국어 |
| `include/set_lang_en.php` | 영어 |
| `include/set_lang_ch.php` | 중국어(간체) |
| `include/set_lang_jp.php` | 일본어 |
| `include/set_lang_tw.php` | 대만 |
| `include/set_lang_hi.php` | 힌디어 |

- `include/com.php`, 루트 `com.php`에서 `$_SESSION['lang']` 및 `?lang=` 파라미터로 분기
- UI 문자열은 `$join_*`, `$login_*` 등 **PHP 변수**로 주입
- `join.php` 일부 alert는 `<?=$join_alert22?>` 형태로 번역 변수 사용

### 4.2 다국어가 **막혀 있는** 지점 (우선 수정 대상)

```php
// include/com.php (42행), com.php (31행)
$_SESSION['lang'] = "kr";  // ← 언어 선택 무시, 항상 한국어 고정
```

### 4.3 i18n 미적용·혼재 영역

| 영역 | 예시 | 권장 조치 |
|------|------|-----------|
| `join.php` / `join2.php` / `join3.php` | JS `alert("지사를 입력하세요")` 등 수백 줄 하드코딩 | `set_lang_*` 키로 통일 또는 JSON locale |
| `main/main.php`, `main/modi.php` | `대리점`, `가맹점`, `내 정보` | `$ma_*` 변수화 |
| `api_signup.php` 응답 `msg` | `"이미 가입된 아이디 입니다."` | `lang` 파라미터 + 메시지 테이블 |
| `lib/config.php` | `$bank_array` 은행명 한글 | locale별 배열 또는 API 코드만 저장 |
| 관리자 `adm/admin/*` | 전면 한글 | 2단계: 프론트만 먼저, 관리자는 후순위 |
| HTML `lang` | `html lang="ko"` 고정 | 세션 언어에 맞게 출력 |

### 4.4 권장 다국어 아키텍처 (추후 개발)

**단기 (레거시 유지)**

1. `$_SESSION['lang']` 강제 고정 **제거**
2. `set_lang_*.php` 키 네이밍 규칙 정리 (`join.*`, `main.*`, `api.*`)
3. 가입·로그인·마이페이지 PHP/JS 문자열을 locale 파일로 이전
4. API: 요청 헤더 `Accept-Language` 또는 `lang` POST 필드

**중기 (유지보수성)**

- PHP 배열 → `locales/ko.json`, `en.json` + 간단한 `t('join.alert.id_duplicate')` 헬퍼
- 관리자 CMS에서 약관·공지 다국어 필드 (`title_ko`, `title_en` 또는 JSON 컬럼)

**장기 (선택)**

- 프론트 분리 시 React/Vue + `i18next` / `vue-i18n`
- URL prefix: `/ko/join`, `/en/join` (SEO·북마크 friendly)

---

## 5. 보안·운영 이슈 (다국어와 별도로 점검 권장)

| 이슈 | 위치 | 설명 |
|------|------|------|
| 시크릿 하드코딩 | `lib/config.php` | `$secret_key`, `$store_key`, DB 접속 정보 — **환경 변수(.env)** 로 이전 |
| 비밀번호 평문 보관 | `api_signup.php` | `C_PASSVIEW` 컬럼 저장 |
| CASTLE 비활성 | `include/com.php` | `castle_referee.php` 주석 처리 |
| 구식 PHP | 전역 | `<?` short tag, `addslashes`, 일부 SQL 문자열 결합 |
| 업로드 디렉터리 | `upload/` | 실행 권한·확장자 검증 필요 |

---

## 6. 데이터베이스 (추정)

| 테이블 | 용도 |
|--------|------|
| `cust_member` | 가맹점·대리점 회원 (`C_DIV`, `C_STATE`, 계층 `C_C_CODE`) |
| `su_info` | 수수료·승인 메일 URL 등 시스템 설정 |
| `userinfo` | 월별 사용자 부가 정보 |
| `board` | 공지 |

정확한 스키마는 DB 덤프 또는 마이그레이션 문서가 저장소에 없으므로 운영 DB에서 확인 필요합니다.

---

## 7. 로컬 실행 시 참고

1. PHP 7.x+ + MySQL, Apache/Nginx document root = 프로젝트 루트
2. `lib/config.php` / `lib/common_db.php` DB 접속 정보 설정
3. `api_list.php`의 API URL을 로컬 또는 스테이징으로 변경
4. CASTLE, SMS, 이메일은 스테이징 키 없이 일부 기능만 테스트 가능

---

## 8. 다국어 개발 로드맵 (제안)

| 단계 | 작업 | 예상 영향 파일 |
|------|------|----------------|
| 1 | `$_SESSION['lang']` 고정 해제, 언어 선택 UI | `com.php`, `include/com.php`, `head.php` |
| 2 | 가입 3종 문자열 locale화 | `join.php`, `join2.php`, `join3.php`, `set_lang_*.php` |
| 3 | API 메시지 locale화 | `api/mallApi/api_signup.php`, `api_login.php` |
| 4 | 마이페이지·공지 | `main/*`, `sub/*` |
| 5 | 관리자·엑셀·정산 | `adm/admin/*` |
| 6 | QA: RTL 불필요, 날짜·전화·주소 포맷 locale | 전역 |

---

## 9. GitHub 저장소

- **Remote**: `https://github.com/ziobiz/Merchant.git`
- **브랜치**: `master`
- **변경**: `www/` 하위 → 문서 루트 평탄화, 누락되었던 `join.php` 등 진입점 복구

---

## 10. 요약

이 프로젝트는 **PHP 모놀리식** 가맹점/대리점 가입·관리 시스템이며, **6개 언어용 locale PHP 파일이 이미 있으나 세션에서 한국어로 고정**되어 실질적으로 단일 언어만 동작합니다. 다국어 개발의 핵심은 (1) 언어 고정 제거, (2) 가입·API·마이페이지의 하드코딩 문자열 이전, (3) 은행/주소 등 locale 의존 데이터 분리입니다.
