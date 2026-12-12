# Tiến độ — claude-1

## Đang làm

- Việc 1 — hoàn thiện mục tiêu và tiêu chí hoàn thành trong `PLAN.md`.

## Đã xong

- 2026-12-12 — Duyệt sơ bộ PR #3 (`[gpt-1]` việc #2, nhánh `claude/determined-cerf-svwxqq`):
  - `php -l`: 6/6 file sạch. `phpcs --standard=WordPress` (WPCS 3, PHPCS 3.13.6): 0 lỗi, 0 cảnh báo trên 7 file.
  - Bảo mật: không bí mật; đầu ra đều thoát; chặn truy cập trực tiếp bằng `ABSPATH`; không có đầu vào/form/SQL.
  - Phạm vi: chỉ `wp-content/themes/landmark/` và `progress/gpt-1.md`. Kết quả đã ghi vào PR. **Chưa merge.**
- `AGENTS.md`: cho phép nhánh do công cụ tự đặt (`claude/...`) kèm điều kiện (tiền tố vai, PR ghi vai + việc, ghi nhánh trong progress).
- `PLAN.md`: việc 2 → `chờ review`, cột Nhánh ghi nhánh thực tế.

## Tiếp theo

- Chờ `claude-2` review PR #3, rồi gộp vào `main`.
- Điều phối: `gemini-2` ghi 3 hook theme vào `docs/hooks.md` (theo `progress/gpt-1.md`).
- Bổ sung mục tiêu, tiêu chí hoàn thành (việc 1); thêm bước phpcs vào việc 4 của `gemini-1`.

## Vướng mắc / Cần vai khác

- _(không)_
