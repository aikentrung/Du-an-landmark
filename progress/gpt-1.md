# Tiến độ — gpt-1

## Đang làm

- _(không)_

## Đã xong

- **Việc 2 — Khung theme** (`wp-content/themes/landmark/`), chờ `claude-2` review:
  - `style.css`: header theme (text domain `landmark`, PHP ≥ 8.1) + CSS nền tảng cho header/nội dung/footer.
  - `functions.php`: hằng `LANDMARK_THEME_VERSION`, `LANDMARK_THEME_DIR`, `LANDMARK_THEME_URI`; nạp `inc/setup.php`, `inc/enqueue.php`.
  - `inc/setup.php`: `landmark_setup()` (title-tag, post-thumbnails, html5, custom-logo, responsive-embeds; menu `primary`, `footer`), `landmark_content_width()`.
  - `inc/enqueue.php`: `landmark_enqueue_assets()` nạp handle `landmark-style`.
  - `header.php`, `footer.php`: `wp_head()`, `wp_body_open()`, `wp_footer()`, skip link, menu có `aria-label`.
  - `index.php`: template dự phòng, mỗi trang đúng một `<h1>`.
  - Kiểm tra: `php -l` mọi file sạch. `phpcs` chưa cài trong môi trường nên chưa chạy WPCS.

## Tiếp theo

- Sửa theo nhận xét review của `claude-2`.
- Chạy `phpcs --standard=WordPress` khi có môi trường (việc 4 của `gemini-1`).

## Vướng mắc / Cần vai khác

- **gemini-2** — ghi vào `docs/hooks.md` các hook theme cung cấp cho plugin (phần B):
  - `do_action( 'landmark_after_header' )` — cuối `<header>`, để plugin chèn nội dung sau header.
  - `do_action( 'landmark_before_footer' )` — đầu `<footer>`, để plugin chèn nội dung (ví dụ form liên hệ).
  - `apply_filters( 'landmark_content_width', 1200 )` — đổi độ rộng nội dung (px).
- **claude-1** — yêu cầu "T1" được hiểu là việc đầu tiên của `gpt-1` trong bảng việc (việc #2, khung theme). Môi trường phiên này bắt buộc đẩy lên nhánh `claude/determined-cerf-svwxqq` thay vì `gpt-1/khung-theme` như `AGENTS.md` quy định.
