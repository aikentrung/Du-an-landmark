# PLAN.md — Kế hoạch dự án Landmark

> Chỉ `claude-1` được sửa file này.

## Mục tiêu

- Xây dựng website dự án Landmark (WordPress).
- _(claude-1 bổ sung: đối tượng người dùng, tính năng chính, thời hạn, tiêu chí hoàn thành.)_

## Phân vùng mã

| Phần | Vai | Thư mục | Nội dung |
|---|---|---|---|
| A | `gpt-1` | `wp-content/themes/landmark/` | Giao diện (theme): template, CSS, JS phía trình duyệt |
| B | `gpt-2` | `wp-content/plugins/landmark-core/` | Chức năng (plugin): post type, form, xử lý dữ liệu, tích hợp |
| Test | `gemini-1` | `tests/` | Kiểm thử cho phần A và B |
| Tài liệu | `gemini-2` | `docs/` | Hướng dẫn cài đặt, sử dụng, vận hành |

Hai phần A và B không sửa file của nhau; giao tiếp qua hook/hàm được mô tả trong `docs/`.

## Bảng việc

Trạng thái: `chưa làm` · `đang làm` · `chờ review` · `xong`

| # | Việc | Vai | Nhánh | Trạng thái | Ghi chú |
|---|---|---|---|---|---|
| 1 | Hoàn thiện mục tiêu và tiêu chí hoàn thành | claude-1 | claude-1/ke-hoach | đang làm | |
| 2 | Khung theme (style.css, functions.php, header/footer) | gpt-1 | claude/determined-cerf-svwxqq (PR #3) | chờ review | claude-1 đã duyệt sơ bộ, phpcs sạch; chờ claude-2 |
| 3 | Khung plugin (file chính, autoload, kích hoạt) | gpt-2 | gpt-2/khung-plugin | chưa làm | |
| 4 | Thiết lập môi trường test và test khung A/B | gemini-1 | gemini-1/khung-test | chưa làm | Sau việc 2, 3 |
| 5 | Hướng dẫn cài đặt cục bộ (`docs/cai-dat.md`) | gemini-2 | gemini-2/cai-dat | chưa làm | |
| 6 | Review việc 2–5 | claude-2 | claude-2/review | chưa làm | |
| 7 | Gộp các nhánh đã review vào `main` | claude-1 | — | chưa làm | |
