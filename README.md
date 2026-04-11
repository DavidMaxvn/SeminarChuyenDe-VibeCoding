### Phase 0. Tao bo khung Laravel chay duoc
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

### Phase 1. Xay nen tang admin va du lieu san pham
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

### Phase 2. Mo hinh hoa san pham, thuoc tinh, bien the, hinh anh

Muc tieu:

- Khong chi luu ten va gia san pham.
- Ho tro san pham cha/con, thuoc tinh, gia tri thuoc tinh, anh dai dien, album anh.

Prompt vibe coding goi y:

```text
Toi can mo hinh san pham cho website ban nong san co the mo rong:
- san pham cha/con
- thuoc tinh va gia tri thuoc tinh
- anh dai dien va nhieu anh phu
- phan loai theo danh muc
Hay tao migration, model relation va form admin de quan ly du lieu nay.
```

Dau vet hien tai:

- `create_products_table`
- `create_attributes_table`
- `create_values_table`
- `add_image_to_products_table`
- `create_product_images_table`
- `create_product_attr_config_table`
- `add_type_to_products_table`
- `add_is_same_price_to_products_table`
- `app/Models/Product.php`
- `app/Http/Controllers/Admin/ProductController.php`

Day la phase rat quan trong vi:

- No quyet dinh cau truc nghiep vu cua du an.
- Ve sau search, chi tiet san pham, gio hang, order deu phu thuoc vao model nay.
