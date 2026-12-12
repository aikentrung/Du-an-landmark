# Skill: Viết mã WordPress

## Khi dùng
Mọi thay đổi trong theme `wp-content/themes/landmark/` (phần A) hoặc plugin `wp-content/plugins/landmark-core/` (phần B). Phân vùng xem `PLAN.md`.

## Nguyên tắc
- Theme chỉ lo **hiển thị**; logic dữ liệu (post type, taxonomy, form, tích hợp) nằm trong plugin. A và B giao tiếp qua hook/hàm đã ghi trong `docs/`.
- Tuân thủ [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/) (PHP, JS, CSS).
- Tiền tố cho mọi hàm, hằng, hook, option, handle: `landmark_` (PHP), `landmark-` (handle CSS/JS). Lớp dùng namespace `Landmark\`.
- Không sửa core WordPress, không sửa plugin bên thứ ba trực tiếp.
- Hỗ trợ PHP ≥ 8.1, WordPress bản ổn định mới nhất.

## Bảo mật (bắt buộc)
- Kiểm tra đầu vào: `sanitize_text_field`, `absint`, `sanitize_email`, `wp_kses_post`…
- Thoát đầu ra: `esc_html`, `esc_attr`, `esc_url`, `wp_kses`.
- Form và AJAX: nonce (`wp_nonce_field` / `check_admin_referer` / `check_ajax_referer`) + `current_user_can`.
- Truy vấn SQL: luôn dùng `$wpdb->prepare`.
- Không commit `wp-config.php`, `.env`, khóa API (xem mục Bảo mật trong `AGENTS.md`).

## SEO & hiệu năng
- HTML ngữ nghĩa, một `<h1>` mỗi trang; dùng `wp_head()`/`wp_footer()` đầy đủ.
- Nạp CSS/JS bằng `wp_enqueue_style/script`, chỉ trên trang cần; JS dùng `defer`.
- Ảnh: `wp_get_attachment_image()` (có `srcset`, `loading="lazy"`), trừ ảnh LCP đầu trang.
- Chuỗi hiển thị bọc `__()` / `esc_html__()` với text domain `landmark`.

## Các bước
1. Đọc `PLAN.md` và `docs/` liên quan; xác định file thuộc phần của vai mình.
2. Tạo nhánh `<vai>/<viec>`.
3. Viết mã từng bước nhỏ; mỗi bước commit `[<vai>] …` và push.
4. Chạy kiểm tra: `php -l` cho file đã sửa; `phpcs --standard=WordPress` nếu có; test trong `tests/` nếu có.
5. Hook/hàm mới mà phần kia cần dùng → ghi vào `progress/<vai>.md` mục "Cần vai khác" để `gemini-2` đưa vào `docs/`.

## Kiểm tra trước khi xong
- [ ] Không lỗi cú pháp, không cảnh báo PHP khi bật `WP_DEBUG`.
- [ ] Mọi đầu vào được làm sạch, mọi đầu ra được thoát.
- [ ] Không có bí mật trong mã.
- [ ] Chỉ sửa file trong phạm vi vai.

## Đầu ra
- Mã trên nhánh của vai, progress đã cập nhật, sẵn sàng cho `claude-2` review.
