# ICOPAY Merchant — 가맹점·대리점 온라인 가입

ICOPAY 가맹점·대리점·간편결제 가맹점의 **온라인 가입** 및 가입 회원 **정보 조회**를 제공하는 PHP 웹 애플리케이션입니다.

## 주요 URL

| 경로 | 설명 |
|------|------|
| `/login.php` | 로그인 |
| `/join.php` | 대리점 가입 (`C_DIV=4`) |
| `/join2.php` | 가맹점 가입 (`C_DIV=5`) |
| `/join3.php` | 간편결제 가맹점 가입 (`C_DIV=6`) |
| `/main/main.php` | 로그인 후 내 정보 |
| `/adm/admin/` | 관리자 |

## 문서

- **[ANALYSIS.md](./ANALYSIS.md)** — 아키텍처, i18n 현황, 다국어 개발 로드맵

## 요구 사항

- PHP 7.x+ (mysqli, curl, session)
- MySQL
- 웹 서버 (Apache/Nginx), document root = 프로젝트 루트

## 설정

1. `lib/config.php`, `lib/common_db.php`에서 DB 및 API 키 설정
2. 운영 시 `lib/config.php`의 시크릿·`store_key`는 환경 변수로 분리 권장

## 다국어

`include/set_lang_*.php` (kr, en, ch, jp, tw, hi)가 준비되어 있습니다.  
현재 `include/com.php`에서 `$_SESSION['lang']`이 `kr`로 고정되어 있어, 다국어 활성화 시 해당 라인 수정이 필요합니다. 자세한 내용은 [ANALYSIS.md](./ANALYSIS.md)를 참고하세요.

## 라이선스

사내/프로젝트 정책에 따릅니다.
