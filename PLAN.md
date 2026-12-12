# PLAN.md — Kế hoạch dự án Landmark

> Chỉ `claude-1` được sửa file này.

## Mục tiêu

Website bán hàng và giới thiệu của **Landmark** (WordPress), chuyên cung cấp:

- **Văn phòng phẩm** — giấy, bút, sổ, file hồ sơ, dụng cụ văn phòng.
- **Tạp phẩm** — đồ dùng gia đình, vệ sinh, tiêu dùng nhanh.
- **Bao bì nhựa** — túi nilon, túi zip, màng bọc, hộp nhựa; nhận in/sản xuất theo yêu cầu.

Website phải giúp khách: tìm đúng sản phẩm nhanh, xem giá/thông tin, **đặt hàng trực tuyến** hoặc **gửi yêu cầu báo giá** (đơn số lượng lớn, bao bì in theo yêu cầu), và liên hệ được ngay.

### Khách hàng (giả định — cần chủ dự án xác nhận, xem việc 0.1)

Yêu cầu gốc chưa ghi rõ khách hàng. Tạm giả định:

| Nhóm | Nhu cầu chính | Trang/chức năng phục vụ |
|---|---|---|
| Doanh nghiệp, văn phòng, trường học (B2B) | Mua văn phòng phẩm định kỳ, số lượng lớn, cần báo giá, hóa đơn VAT | Danh mục, yêu cầu báo giá, liên hệ |
| Cửa hàng bán lẻ, tạp hóa, quán ăn, shop online | Mua bao bì nhựa, tạp phẩm theo lô; bao bì in logo | Danh mục bao bì, dịch vụ in theo yêu cầu, báo giá |
| Khách lẻ (B2C) | Mua ít, cần giá rõ, đặt nhanh trên điện thoại | Tìm kiếm, giỏ hàng, thanh toán |

### Hiện trạng (cần xác nhận, xem việc 0.2)

Yêu cầu gốc chưa ghi rõ đã có tên miền/hosting/theme cũ hay chưa. **Tạm giả định: chưa có gì** — làm mới hoàn toàn, theme và plugin tự viết. Nếu đã có site cũ → thêm việc chuyển dữ liệu và chuyển hướng 301 (việc 7.3).

### Quyết định kỹ thuật

| Vấn đề | Quyết định | Lý do |
|---|---|---|
| Nền tảng | WordPress bản ổn định mới nhất, PHP ≥ 8.1 | Theo `skills/code-wp.md` |
| Đặt hàng | **WooCommerce** (giỏ hàng, thanh toán, quản lý đơn) — không tự viết giỏ hàng | Ổn định, ít lỗi, đội vận hành quen dùng |
| Thanh toán | COD + chuyển khoản ngân hàng (giai đoạn 1); cổng thanh toán online để sau | Đơn giản, không cần khóa API ngay |
| Báo giá số lượng lớn | Form "Yêu cầu báo giá" trong plugin `landmark-core` | Bao bì in theo yêu cầu không có giá cố định |
| Form liên hệ | Tự viết trong `landmark-core` (lưu vào admin + gửi email), không dùng plugin form bên thứ ba | Kiểm soát bảo mật, chống spam, nhẹ |
| Tìm kiếm | Tìm kiếm WordPress, giới hạn sản phẩm + bài viết, có gợi ý tức thì (AJAX) | Không cần dịch vụ ngoài |
| Ngôn ngữ | Tiếng Việt (text domain `landmark`) | |

### Sơ đồ trang

| Trang | Đường dẫn | Ghi chú |
|---|---|---|
| Trang chủ | `/` | Banner, 3 nhóm danh mục, sản phẩm nổi bật, dịch vụ, tin mới, CTA báo giá/liên hệ |
| Giới thiệu | `/gioi-thieu/` | Câu chuyện, năng lực, kho/xưởng, khách hàng tiêu biểu |
| Sản phẩm (cửa hàng) | `/san-pham/` | Lưới sản phẩm, lọc theo danh mục, sắp xếp |
| Danh mục | `/danh-muc/van-phong-pham/`, `/danh-muc/tap-pham/`, `/danh-muc/bao-bi-nhua/` | Có đoạn giới thiệu SEO đầu/cuối trang |
| Chi tiết sản phẩm | `/san-pham/<slug>/` | Ảnh, giá, quy cách, nút "Thêm vào giỏ" và "Yêu cầu báo giá" |
| Dịch vụ | `/dich-vu/` | In bao bì theo yêu cầu, cung cấp VPP cho doanh nghiệp, giao hàng |
| Tin tức | `/tin-tuc/` và `/tin-tuc/<slug>/` | Bài viết, chuyên mục, phân trang |
| Liên hệ | `/lien-he/` | Form liên hệ, địa chỉ, bản đồ, điện thoại, Zalo |
| Giỏ hàng / Thanh toán / Tài khoản | `/gio-hang/`, `/thanh-toan/`, `/tai-khoan/` | Trang WooCommerce, giao diện theo theme |
| Tìm kiếm | `/?s=...` | Kết quả tách sản phẩm và bài viết |
| 404 | — | Gợi ý tìm kiếm và danh mục |

### Tiêu chí hoàn thành dự án

- [ ] Đủ các trang trong sơ đồ trang, hiển thị đúng trên di động (≥ 360px) và máy tính.
- [ ] Khách đặt được một đơn từ đầu đến cuối (tìm → giỏ → thanh toán COD/chuyển khoản) và quản trị thấy đơn trong admin, nhận email.
- [ ] Form liên hệ và form báo giá: gửi thành công, lưu trong admin, gửi email; chặn được spam cơ bản; có test tự động.
- [ ] Tìm kiếm trả về đúng sản phẩm/bài viết theo tên, mã sản phẩm (SKU).
- [ ] PageSpeed (di động) ≥ 80 cho trang chủ, danh mục, chi tiết sản phẩm; không lỗi Core Web Vitals nghiêm trọng.
- [ ] SEO cơ bản: mỗi trang có title/meta description riêng, một `<h1>`, sitemap, schema `Organization`, `Product`, `BreadcrumbList`.
- [ ] Không lỗi/cảnh báo PHP khi bật `WP_DEBUG`; tất cả test trong `tests/` chạy qua.
- [ ] Có tài liệu cài đặt, hook A↔B, vận hành trong `docs/`.
- [ ] Đã triển khai lên hosting thật với HTTPS, có sao lưu tự động.

## Phân vùng mã

| Phần | Vai | Thư mục | Nội dung |
|---|---|---|---|
| A | `gpt-1` | `wp-content/themes/landmark/` | Giao diện (theme): template, CSS, JS phía trình duyệt, template WooCommerce ghi đè |
| B | `gpt-2` | `wp-content/plugins/landmark-core/` | Chức năng (plugin): form liên hệ/báo giá, tìm kiếm AJAX, tùy biến WooCommerce, schema, cài đặt |
| Test | `gemini-1` | `tests/` | Kiểm thử cho phần A và B |
| Tài liệu, nội dung, SEO | `gemini-2` | `docs/`, `content/`, `seo/` | Hướng dẫn; nội dung trang, sản phẩm, bài viết; từ khóa |

Hai phần A và B không sửa file của nhau; giao tiếp qua hook/hàm được mô tả trong `docs/hooks.md`.

### Giao tiếp A↔B dự kiến (gpt-2 cung cấp, gpt-1 dùng; tên chốt ở việc 1.4)

| Tên | Loại | Dùng cho |
|---|---|---|
| `[landmark_lien_he]` / `landmark_render_contact_form()` | Shortcode / hàm | Trang Liên hệ |
| `[landmark_bao_gia]` / `landmark_render_quote_form( $product_id )` | Shortcode / hàm | Trang Dịch vụ, chi tiết sản phẩm |
| `landmark_get_setting( $key )` | Hàm | Hotline, Zalo, địa chỉ, giờ làm việc dùng ở header/footer |
| `landmark_search_endpoint` (REST `landmark/v1/search`) | REST | Ô tìm kiếm gợi ý trên header |
| `landmark_before_contact_form` / `landmark_after_contact_form` | Action | Theme chèn nội dung quanh form |

Theme phải chạy được (không lỗi) khi plugin chưa bật: kiểm tra `function_exists()` trước khi gọi.

## Bảng việc

Trạng thái: `chưa làm` · `đang làm` · `chờ review` · `xong`

Mỗi việc chỉ được chuyển sang `chờ review` khi **đạt hết điều kiện** ở cột cuối. Việc có skill thì phải làm theo skill (xem `AGENTS.md`). Mỗi việc code/nội dung xong đều qua `claude-2` review (việc 8.x) trước khi `claude-1` gộp.

### Giai đoạn 0 — Chốt yêu cầu

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 0.1 | Xác nhận nhóm khách hàng mục tiêu | claude-1 | claude-1/ke-hoach | — | đang làm | Chủ dự án xác nhận bảng "Khách hàng" (hoặc sửa); PLAN.md cập nhật |
| 0.2 | Xác nhận hiện trạng: tên miền, hosting, site/theme cũ | claude-1 | claude-1/ke-hoach | — | đang làm | Ghi rõ có/không từng mục; nếu có site cũ → mở việc 7.3 |
| 0.3 | Ghi thông tin doanh nghiệp (claude-1 thu từ chủ dự án): tên, logo, địa chỉ, hotline, Zalo, email nhận đơn, tài khoản ngân hàng, màu thương hiệu | gemini-2 | gemini-2/thong-tin | 0.1 | chưa làm | Có file `content/thong-tin-doanh-nghiep.md` (không chứa mật khẩu); logo gốc trong `content/anh/` |
| 0.4 | Danh sách sản phẩm ban đầu (tên, SKU, danh mục, giá, quy cách, ảnh) | gemini-2 | gemini-2/thong-tin | 0.3 | chưa làm | File CSV ở `content/san-pham/danh-sach.csv` theo mẫu nhập WooCommerce, ≥ 10 sản phẩm mỗi danh mục |

### Giai đoạn 1 — Khung dự án

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 1.1 | Môi trường cục bộ (Docker hoặc wp-env): WP + WooCommerce, `.env.example` | gemini-2 | gemini-2/cai-dat | — | chưa làm | `docs/cai-dat.md`: người mới làm theo dựng được site trong ≤ 15 phút; `.env.example` chỉ có giá trị giả |
| 1.2 | Khung theme: `style.css`, `functions.php`, `header.php`, `footer.php`, `index.php`, nạp CSS/JS, menu, logo | gpt-1 | gpt-1/khung-theme | 1.1 | chưa làm | Kích hoạt theme không lỗi với `WP_DEBUG`; đăng ký menu chính + chân trang; `php -l` sạch; chạy được khi plugin tắt |
| 1.3 | Khung plugin: file chính, namespace `Landmark\`, autoload, kích hoạt/hủy kích hoạt, trang cài đặt (hotline, Zalo, địa chỉ, email nhận) | gpt-2 | gpt-2/khung-plugin | 1.1 | chưa làm | Kích hoạt/hủy không lỗi; `landmark_get_setting()` trả đúng giá trị đã lưu; cài đặt được làm sạch đầu vào, chỉ `manage_options` sửa được |
| 1.4 | Chốt danh sách hook/hàm A↔B | gpt-2 | gpt-2/khung-plugin | 1.3 | chưa làm | Bảng "Giao tiếp A↔B" đã chốt tên, tham số, giá trị trả về; ghi vào `progress/gpt-2.md` để gemini-2 đưa vào `docs/hooks.md` |
| 1.5 | Môi trường test: PHPUnit (WP test suite) + Playwright cho E2E; chạy trong CI GitHub Actions | gemini-1 | gemini-1/khung-test | 1.2, 1.3 | chưa làm | `tests/README.md` có lệnh chạy; 1 test mẫu cho theme, 1 cho plugin đều qua; CI chạy trên mỗi PR |
| 1.6 | Viết `docs/hooks.md` | gemini-2 | gemini-2/hooks | 1.4 | chưa làm | Mỗi hook/hàm có mô tả, tham số, ví dụ gọi; khớp mã của gpt-2 |

### Giai đoạn 2 — Giao diện các trang

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 2.1 | Hệ thống thiết kế: màu, font, nút, lưới, khoảng cách (CSS biến) | gpt-1 | gpt-1/thiet-ke | 1.2, 0.3 | chưa làm | Dùng màu thương hiệu từ 0.3; tương phản chữ đạt WCAG AA; không nạp font/thư viện ngoài không cần thiết |
| 2.2 | Header (logo, menu, ô tìm kiếm, giỏ hàng, hotline) + footer (thông tin, menu, mạng xã hội) | gpt-1 | gpt-1/header-footer | 2.1 | chưa làm | Menu di động mở/đóng được bằng bàn phím; hotline/Zalo lấy qua `landmark_get_setting()`; hiển thị đúng ở 360px, 768px, 1280px |
| 2.3 | Trang chủ (`front-page.php`) | gpt-1 | gpt-1/trang-chu | 2.2 | chưa làm | Đủ khối: banner, 3 danh mục, sản phẩm nổi bật, dịch vụ, tin mới, CTA; một `<h1>`; ảnh đầu trang không lazy, còn lại lazy |
| 2.4 | Mẫu trang thường (`page.php`) dùng cho Giới thiệu, Dịch vụ | gpt-1 | gpt-1/trang-tinh | 2.2 | chưa làm | Hiển thị nội dung từ trình soạn thảo đúng; có breadcrumb |
| 2.5 | Tin tức: `home.php`/`archive.php`, `single.php`, phân trang, bài liên quan | gpt-1 | gpt-1/tin-tuc | 2.2 | chưa làm | Danh sách có ảnh đại diện, ngày, tóm tắt; phân trang chạy; chuyên mục lọc đúng |
| 2.6 | Trang Liên hệ (`page-lien-he.php`): thông tin, bản đồ nhúng lười, chỗ đặt form | gpt-1 | gpt-1/lien-he | 2.2, 1.4 | chưa làm | Gọi form qua shortcode/hàm A↔B; bản đồ chỉ tải khi cuộn tới; trang không lỗi khi plugin tắt |
| 2.7 | Trang tìm kiếm và 404 | gpt-1 | gpt-1/tim-kiem-404 | 2.2 | chưa làm | Kết quả tách nhóm Sản phẩm / Tin tức; 404 có ô tìm kiếm + link danh mục |

### Giai đoạn 3 — Sản phẩm và đặt hàng (WooCommerce)

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 3.1 | Cấu hình WooCommerce: tiền VND, danh mục 3 nhóm + danh mục con, COD + chuyển khoản, phí giao hàng, email đơn hàng tiếng Việt | gpt-2 | gpt-2/woocommerce | 1.3 | chưa làm | Cấu hình bằng mã/WP-CLI tái lập được (không chỉ bấm tay); ghi lại bước trong progress để đưa vào docs |
| 3.2 | Giao diện cửa hàng + danh mục: lưới, lọc theo danh mục, sắp xếp, mô tả SEO đầu/cuối | gpt-1 | gpt-1/cua-hang | 2.2, 3.1 | chưa làm | Ghi đè template trong `theme/woocommerce/`; 2 cột di động, 4 cột máy tính; đoạn mô tả danh mục hiển thị |
| 3.3 | Giao diện chi tiết sản phẩm: ảnh, giá, SKU, quy cách, thêm vào giỏ, nút "Yêu cầu báo giá", sản phẩm liên quan | gpt-1 | gpt-1/chi-tiet-sp | 3.2, 4.2 | chưa làm | Sản phẩm không có giá → hiện "Liên hệ" và chỉ nút báo giá; thêm vào giỏ cập nhật số lượng trên header |
| 3.4 | Giao diện giỏ hàng, thanh toán, tài khoản | gpt-1 | gpt-1/thanh-toan | 3.2 | chưa làm | Form thanh toán gọn cho di động (họ tên, SĐT, địa chỉ, ghi chú; email không bắt buộc); đặt đơn COD thành công |
| 3.5 | Tùy biến đặt hàng trong plugin: đơn tối thiểu, trường SĐT bắt buộc + kiểm tra định dạng VN, thông tin xuất hóa đơn VAT (tên công ty, MST) tùy chọn | gpt-2 | gpt-2/dat-hang | 3.1 | chưa làm | SĐT sai định dạng bị báo lỗi; MST lưu vào đơn và hiện trong admin + email; có test PHPUnit |
| 3.6 | Nhập sản phẩm ban đầu từ CSV (0.4) | gemini-2 | gemini-2/nhap-sp | 0.4, 3.1 | chưa làm | Mọi sản phẩm vào đúng danh mục, có ảnh, SKU không trùng; mô tả theo `skills/viet-bai-seo.md` |

### Giai đoạn 4 — Chức năng (plugin)

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 4.1 | Form liên hệ: họ tên, SĐT, email, nội dung; lưu post type riêng; email thông báo; chống spam (nonce, honeypot, giới hạn tần suất) | gpt-2 | gpt-2/form-lien-he | 1.4 | chưa làm | Gửi được bằng AJAX và khi tắt JS; dữ liệu làm sạch/thoát đúng; quản trị xem danh sách trong admin; spam bot đơn giản bị chặn; có test PHPUnit |
| 4.2 | Form yêu cầu báo giá: sản phẩm (tự điền khi mở từ trang sản phẩm), số lượng, quy cách/in logo, đính kèm file thiết kế | gpt-2 | gpt-2/form-bao-gia | 4.1 | chưa làm | File đính kèm chỉ cho phép jpg/png/pdf/ai ≤ 10MB, lưu ngoài thư mục truy cập công khai hoặc có kiểm soát; email gửi kèm link; có test |
| 4.3 | Tìm kiếm: theo tên, SKU, nội dung; REST `landmark/v1/search` trả gợi ý | gpt-2 | gpt-2/tim-kiem | 3.1 | chưa làm | Tìm theo SKU ra đúng sản phẩm; tiếng Việt có dấu/không dấu đều ra kết quả; phản hồi REST < 500ms với 500 sản phẩm; có test |
| 4.4 | Ô tìm kiếm gợi ý tức thì trên header (JS) | gpt-1 | gpt-1/tim-kiem-js | 2.2, 4.3 | chưa làm | Gợi ý sau khi gõ ≥ 2 ký tự, có debounce; dùng được bằng bàn phím; Enter vẫn đến trang kết quả khi JS lỗi |
| 4.5 | Schema JSON-LD (`Organization`, `Product`, `BreadcrumbList`, `Article`), nút gọi/Zalo nổi | gpt-2 | gpt-2/schema | 3.1 | chưa làm | Rich Results Test không báo lỗi cho trang chủ, sản phẩm, bài viết |

### Giai đoạn 5 — Nội dung và SEO

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 5.1 | Nghiên cứu từ khóa cho 3 danh mục + trang dịch vụ | gemini-2 | gemini-2/tu-khoa | — | chưa làm | `seo/tu-khoa/` có bảng từ khóa chính/phụ, ý định tìm kiếm, trang đích; mỗi trang một từ khóa chính, không trùng |
| 5.2 | Nội dung Giới thiệu, Dịch vụ, Liên hệ, trang chủ | gemini-2 | gemini-2/noi-dung-trang | 0.3, 5.1 | chưa làm | Theo `skills/viet-bai-seo.md`; file `content/landing/*.md` có front matter đủ |
| 5.3 | Mô tả 3 trang danh mục | gemini-2 | gemini-2/danh-muc | 5.1 | chưa làm | `content/danh-muc/*.md`, mỗi trang ≥ 300 từ, có từ khóa chính trong title, H1, đoạn đầu |
| 5.4 | 6 bài tin tức đầu tiên (2 bài mỗi nhóm) | gemini-2 | gemini-2/bai-viet | 5.1 | chưa làm | `content/bai-viet/*.md` theo skill; mỗi bài có liên kết nội bộ tới danh mục liên quan |
| 5.5 | Ảnh: logo, banner, ảnh danh mục, ảnh dịch vụ | gemini-2 | gemini-2/anh | 0.3 | chưa làm | Theo `skills/tao-anh.md`: WebP, đặt tên theo slug, có alt, nguồn/giấy phép ghi trong `content/anh/nguon-anh.md` |

### Giai đoạn 6 — Kiểm thử và tài liệu

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 6.1 | Test E2E luồng đặt hàng: tìm → thêm giỏ → thanh toán COD → đơn có trong admin | gemini-1 | gemini-1/test-dat-hang | 3.4, 3.5 | chưa làm | Playwright qua trên Chromium, khung di động và máy tính |
| 6.2 | Test form liên hệ và báo giá (hợp lệ, thiếu trường, spam, file sai loại) | gemini-1 | gemini-1/test-form | 4.1, 4.2 | chưa làm | Mỗi trường hợp có 1 test; test file sai loại/quá cỡ bị từ chối |
| 6.3 | Test tìm kiếm (tên, SKU, có/không dấu, không có kết quả) | gemini-1 | gemini-1/test-tim-kiem | 4.3, 4.4 | chưa làm | Tất cả trường hợp qua |
| 6.4 | Kiểm tra hiệu năng, khả năng truy cập, SEO kỹ thuật (Lighthouse) cho trang chủ, danh mục, sản phẩm, liên hệ | gemini-1 | gemini-1/lighthouse | giai đoạn 2–5 | chưa làm | Báo cáo trong `tests/bao-cao/`; Performance di động ≥ 80, Accessibility ≥ 90, SEO ≥ 95; lỗi được ghi thành yêu cầu cho gpt-1/gpt-2 |
| 6.5 | `docs/van-hanh.md`: thêm sản phẩm, xử lý đơn, xem form liên hệ/báo giá, sao lưu, cập nhật | gemini-2 | gemini-2/van-hanh | giai đoạn 3–4 | chưa làm | Người không biết kỹ thuật làm theo được; có ảnh chụp màn hình |

### Giai đoạn 7 — Triển khai

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 7.1 | Chọn/chuẩn bị hosting + tên miền, HTTPS, email gửi đi (SMTP) | claude-1 | — | 0.2 | chưa làm | Hosting PHP ≥ 8.1, có SSL; email đơn hàng không vào spam (SPF/DKIM); bí mật chỉ lưu trên server/`.env` |
| 7.2 | Triển khai lên hosting, cài sao lưu tự động, Search Console, sitemap | gemini-2 | gemini-2/trien-khai | 7.1, giai đoạn 6 | chưa làm | Site chạy HTTPS; sao lưu hằng ngày thử khôi phục được; sitemap đã gửi; `docs/trien-khai.md` ghi các bước |
| 7.3 | (Chỉ khi có site cũ) Chuyển dữ liệu + chuyển hướng 301 URL cũ | gpt-2 | gpt-2/chuyen-huong | 0.2 | chưa làm | Mọi URL cũ có lượt truy cập chuyển 301 đúng trang mới; không có chuỗi chuyển hướng |
| 7.4 | Nghiệm thu với chủ dự án theo "Tiêu chí hoàn thành dự án" | claude-1 | — | 7.2 | chưa làm | Mọi ô trong tiêu chí được đánh dấu; còn lỗi → mở việc mới |

### Giai đoạn 8 — Review và gộp (chạy liên tục)

| # | Việc | Vai | Nhánh | Phụ thuộc | Trạng thái | Điều kiện đạt |
|---|---|---|---|---|---|---|
| 8.1 | Review mỗi việc ở trạng thái `chờ review` | claude-2 | claude-2/review | — | chưa làm | Kiểm tra theo "Kiểm tra trước khi xong" của skill tương ứng + điều kiện đạt của việc; kết luận "đạt / cần sửa" ghi trong `progress/claude-2.md` hoặc PR |
| 8.2 | Gộp nhánh đã review "đạt" vào `main`, cập nhật bảng việc | claude-1 | — | 8.1 | chưa làm | CI xanh; không xung đột; trạng thái việc chuyển `xong` |

## Câu hỏi mở (cần chủ dự án trả lời)

1. Khách hàng chính là doanh nghiệp (B2B), cửa hàng bán lẻ hay khách lẻ? Ưu tiên nhóm nào?
2. Đã có tên miền, hosting, website/theme cũ chưa? Nếu có: tên miền, nhà cung cấp hosting (không gửi mật khẩu qua git).
3. Sản phẩm có hiện giá công khai không, hay một phần chỉ "Liên hệ báo giá"?
4. Có nhận in bao bì theo yêu cầu (logo, kích thước) không? Đơn tối thiểu bao nhiêu?
5. Phạm vi giao hàng và cách tính phí giao hàng?
6. Cần xuất hóa đơn VAT trên đơn hàng không?
7. Có cần cổng thanh toán online (VNPay, MoMo…) ở giai đoạn đầu không?
