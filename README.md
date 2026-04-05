 Phase 0. Tao bo khung Laravel chay duoc
Muc tieu:
- Tao project Laravel 9.
- Cau hinh `.env`, database, autoload, web entrypoint, artisan.
- Dam bao app boot duoc qua web va command line.
Prompt vibe coding goi y:
text
Hay scaffold cho toi mot project Laravel 9 de xay website ban nong san.
Toi can bo khung chay duoc voi MySQL, route web, route admin, auth co the mo rong sau nay.
File cot loi hinh thanh:
- `public/index.php`
- `bootstrap/app.php`
- `artisan`
- `composer.json`
- `config/app.php`
- `config/database.php`
- `.env`
Ket qua phase:
- App chay duoc tren localhost.
- Da noi database.
- Da co nen tang de them model, migration, route, controller.

 Phase 1. Xay nen tang admin va du lieu san pham
Muc tieu:

- Tao bang `admins`.
- Tao CRUD co ban cho san pham trong admin.
- Dat nen cho nguoi quan tri nhap du lieu truoc khi mo web ban hang.
Prompt vibe coding goi y:
text
Hay tao cho toi he thong admin dang nhap bang guard rieng, co trang quan ly san pham co ban, danh sach, tao moi, sua, xoa.
Dau vet hien tai:
- `database/migrations/2023_02_11_141113_create_admins_table.php`
- `app/Http/Controllers/Admin/AuthController.php`
- `app/Http/Controllers/Admin/ProductController.php`
- `config/auth.php`
- `routes/admin.php`
Y nghia:
- Du an duoc khoi dong theo huong "quan tri truoc, ban hang sau".
- Day la cach hop ly vi san pham, danh muc, banner, kho phai co truoc khi public site.
