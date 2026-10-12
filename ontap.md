# Ôn tập Git — Dự án TourDuLich

> Tài liệu dành cho **thành viên nhóm** thực hành commit trên dự án lớn chung.  
> Mục tiêu: tạo nhánh riêng, commit an toàn, không ảnh hưởng code của người khác.

---

## Mục lục

1. [Quy trình làm việc an toàn trong nhóm](#1-quy-trình-làm-việc-an-toàn-trong-nhóm)
2. [Tạo nhánh riêng của bạn](#2-tạo-nhánh-riêng-của-bạn)
3. [10 cách sửa file đơn giản để thực hành commit](#3-10-cách-sửa-file-đơn-giản-để-thực-hành-commit)
4. [Các lệnh Git cơ bản](#4-các-lệnh-git-cơ-bản)
5. [Conflict thường gặp và cách giải quyết](#5-conflict-thường-gặp-và-cách-giải-quyết)

---

## 1. Quy trình làm việc an toàn trong nhóm

Vì **tourdulich** là dự án chung của cả nhóm, hãy tuân thủ:

| Việc nên làm | Việc không nên làm |
|---|---|
| Commit trên **nhánh riêng** của mình | Commit trực tiếp lên `main` / `master` |
| `git pull` trước khi bắt đầu làm việc | Sửa file người khác đang làm mà không báo |
| Commit nhỏ, rõ ràng (1 tính năng / 1 sửa lỗi) | Gom nhiều thay đổi không liên quan vào 1 commit |
| Tạo Pull Request (PR) để nhóm review | Push code chưa chạy được lên remote |

**Luồng làm việc chuẩn:**

```
main (nhánh chính — cả nhóm dùng chung)
  │
  └── feature/ten-cua-ban   ← bạn làm việc ở đây
         │
         └── commit → push → tạo PR → merge vào main
```

---

## 2. Tạo nhánh riêng của bạn

### Bước 1: Cập nhật code mới nhất từ nhóm

```bash
# Di chuyển vào thư mục dự án
cd c:\xampp\htdocs\tour1\tourdulich

# Xem nhánh hiện tại
git branch

# Chuyển về nhánh chính (thường là main hoặc master)
git checkout main

# Lấy code mới nhất từ remote
git pull origin main
```

> Nếu nhóm dùng `master` thay vì `main`, thay `main` bằng `master` trong các lệnh.

### Bước 2: Tạo nhánh mới

Đặt tên nhánh theo quy ước: `feature/tên-bạn-mô-tả-ngắn`

```bash
# Cách 1: Tạo và chuyển sang nhánh mới (khuyên dùng)
git checkout -b feature/tuan

# Cách 2: Tạo rồi chuyển riêng
git branch feature/tuan
git checkout feature/tuan
```

**Ví dụ tên nhánh hay dùng:**

| Loại công việc | Ví dụ tên nhánh |
|---|---|
| Thực hành / học Git | `feature/ten-ban-on-tap-git` |
| Sửa giao diện | `feature/ten-ban-sua-header` |
| Sửa lỗi | `fix/ten-ban-loi-dang-nhap` |
| Thêm tính năng | `feature/ten-ban-them-wishlist` |

### Bước 3: Làm việc → Commit → Push

```bash
# Sửa file (xem mục 3 bên dưới)

# Kiểm tra file đã thay đổi
git status

# Thêm file vào staging
git add ontap.md

# Commit với message rõ ràng
git commit -m "docs: thêm file ontap.md hướng dẫn ôn tập Git"

# Đẩy nhánh lên remote (lần đầu cần -u)
git push -u origin feature/tuan
```

### Bước 4: Tạo Pull Request (trên GitHub/GitLab)

Sau khi `git push`, vào trang repository trên web → **Compare & pull request** → mô tả thay đổi → gửi để nhóm review.

---

## 3. 10 cách sửa file đơn giản để thực hành commit

Các thay đổi dưới đây **an toàn**, không phá code, phù hợp để luyện `add` → `commit` → `push`.

---

### Cách 1: Thêm comment vào `Dockerfile`

**File:** `Dockerfile`  
**Sửa:** Thêm 1 dòng comment ở cuối file.

```dockerfile
# File này dùng để build image PHP + Apache cho dự án TourDuLich
EXPOSE 80
```

**Commit mẫu:**
```bash
git add Dockerfile
git commit -m "docs: thêm comment mô tả Dockerfile"
```

---

### Cách 2: Thêm dòng vào cuối `readme.md`

**File:** `readme.md`  
**Sửa:** Thêm mục ghi chú cá nhân ở cuối file.

```markdown
---
> Ghi chú: [Tên bạn] — thực hành Git ngày [ngày/tháng/năm]
```

**Commit mẫu:**
```bash
git add readme.md
git commit -m "docs: thêm ghi chú thực hành Git"
```

---

### Cách 3: Thêm file mới `ontap.md` (file này)

**File:** `ontap.md` (file bạn đang đọc)  
**Sửa:** Tạo file mới hoàn toàn.

```bash
git add ontap.md
git commit -m "docs: thêm tài liệu ôn tập Git cho thành viên nhóm"
```

---

### Cách 4: Sửa comment trong `includes/config.php`

**File:** `includes/config.php`  
**Sửa:** Thêm hoặc sửa 1 dòng comment PHP, **không đụng** dòng code cấu hình.

```php
<?php
// Cấu hình kết nối database — TourDuLich
// ...
```

**Commit mẫu:**
```bash
git add includes/config.php
git commit -m "docs: cập nhật comment file config"
```

---

### Cách 5: Thêm dòng comment trong `public/css/theme-colors.css`

**File:** `public/css/theme-colors.css`  
**Sửa:** Thêm comment mô tả màu chủ đạo ở đầu file.

```css
/* Theme màu chính của website TourDuLich */
```

**Commit mẫu:**
```bash
git add public/css/theme-colors.css
git commit -m "style: thêm comment mô tả theme colors"
```

---

### Cách 6: Thêm comment trong `js/app.js`

**File:** `js/app.js`  
**Sửa:** Thêm 1 dòng comment ở đầu file.

```javascript
// Script chính phía client — TourDuLich
```

**Commit mẫu:**
```bash
git add js/app.js
git commit -m "docs: thêm comment đầu file app.js"
```

---

### Cách 7: Bổ sung mục vào `.gitignore`

**File:** `.gitignore`  
**Sửa:** Thêm pattern bỏ qua file tạm (không ảnh hưởng code).

```
# File tạm khi thực hành
*.tmp
scratch/
```

**Commit mẫu:**
```bash
git add .gitignore
git commit -m "chore: bổ sung pattern ignore file tạm"
```

---

### Cách 8: Sửa tiêu đề trong `app/views/home/index.php`

**File:** `app/views/home/index.php`  
**Sửa:** Thêm khoảng trắng hoặc sửa text hiển thị nhỏ (ví dụ thêm dấu chấm, sửa chữ hoa/thường) — **chỉ khi bạn chắc không ai đang sửa file này**.

**Commit mẫu:**
```bash
git add app/views/home/index.php
git commit -m "ui: chỉnh sửa nhỏ tiêu đề trang chủ"
```

---

### Cách 9: Thêm file `.gitkeep` trong thư mục trống

**File:** `scratch/.gitkeep` (tạo mới, nội dung để trống hoặc 1 dòng comment)  
**Mục đích:** Giữ thư mục trên Git mà không cần file thật.

```bash
# Tạo file
echo. > scratch/.gitkeep

git add scratch/.gitkeep
git commit -m "chore: thêm .gitkeep cho thư mục scratch"
```

---

### Cách 10: Sửa `docker-compose.yml` — chỉ thêm comment

**File:** `docker-compose.yml`  
**Sửa:** Thêm comment YAML, **không đổi** port, service name, volume.

```yaml
# Docker Compose — môi trường dev TourDuLich
```

**Commit mẫu:**
```bash
git add docker-compose.yml
git commit -m "docs: thêm comment mô tả docker-compose"
```

---

### Gợi ý thực hành theo thứ tự

| Lần | Việc làm | Lệnh chính |
|:---:|---|---|
| 1 | Tạo nhánh | `git checkout -b feature/ten-ban-on-tap` |
| 2 | Sửa Cách 1 | `git add` → `git commit` |
| 3 | Sửa Cách 2 | `git add` → `git commit` |
| 4 | Push lên remote | `git push -u origin feature/ten-ban-on-tap` |
| 5 | Tiếp tục Cách 3–10 | mỗi cách = 1 commit riêng |

---

## 4. Các lệnh Git cơ bản

### 4.1. Cấu hình lần đầu (chỉ làm 1 lần)

```bash
git config --global user.name "Nguyễn Văn A"
git config --global user.email "email@example.com"
```

### 4.2. Xem trạng thái

```bash
git status          # File đã sửa, đã stage chưa
git diff            # Xem chi tiết thay đổi (chưa stage)
git diff --staged   # Xem thay đổi đã stage (sẵn sàng commit)
git log --oneline   # Lịch sử commit (dạng ngắn)
git branch          # Danh sách nhánh local
git branch -a       # Tất cả nhánh (local + remote)
```

### 4.3. Làm việc với thay đổi

```bash
git add ten-file.php           # Stage 1 file
git add .                      # Stage tất cả file đã sửa
git add public/css/            # Stage cả thư mục

git commit -m "mô tả ngắn"     # Commit
git commit -am "mô tả"         # Stage + commit (chỉ file đã track)

git restore ten-file.php       # Hủy thay đổi chưa stage
git restore --staged ten-file  # Bỏ file khỏi staging
```

### 4.4. Nhánh (branch)

```bash
git branch                          # Xem nhánh
git checkout ten-nhanh              # Chuyển nhánh
git checkout -b feature/ten-moi     # Tạo + chuyển nhánh mới
git branch -d feature/ten-cu        # Xóa nhánh local (đã merge)
git merge feature/ten-nhanh         # Gộp nhánh vào nhánh hiện tại
```

### 4.5. Đồng bộ với remote

```bash
git remote -v                       # Xem URL remote
git fetch origin                    # Tải thông tin mới, chưa merge
git pull origin main                # fetch + merge từ main
git push origin ten-nhanh           # Đẩy nhánh lên remote
git push -u origin ten-nhanh        # Push lần đầu, gắn tracking
```

### 4.6. Hoàn tác (cẩn thận khi dùng)

```bash
git checkout -- ten-file.php        # Hủy sửa file (chưa commit)
git reset HEAD ten-file.php         # Bỏ khỏi staging
git reset --soft HEAD~1             # Hủy commit cuối, giữ thay đổi
git revert HEAD                     # Tạo commit mới đảo ngược commit cuối (an toàn trên nhánh chung)
```

### 4.7. Quy ước message commit (khuyên dùng)

```
loại: mô tả ngắn

Ví dụ:
docs: thêm hướng dẫn Git
fix: sửa lỗi đăng nhập sai mật khẩu
feat: thêm nút yêu thích tour
style: chỉnh màu nút trang chủ
chore: cập nhật .gitignore
```

| Loại | Ý nghĩa |
|---|---|
| `feat` | Tính năng mới |
| `fix` | Sửa lỗi |
| `docs` | Tài liệu, comment |
| `style` | Giao diện, format (không đổi logic) |
| `chore` | Việc phụ (config, ignore, ...) |

---

## 5. Conflict thường gặp và cách giải quyết

**Conflict (xung đột)** xảy ra khi Git không tự gộp được 2 thay đổi cùng chỗ trong 1 file.

---

### Tình huống 1: Hai người sửa cùng 1 dòng

**Ví dụ:** Cả bạn và đồng đội sửa dòng tiêu đề trong `includes/header.php`.

- Bạn (nhánh `feature/ban-a`): đổi thành `Tour Du Lịch Việt Nam`
- Đồng đội (đã merge vào `main`): đổi thành `Khám Phá Việt Nam`

**Khi bạn `git pull origin main` (hoặc `git merge main`), Git báo:**

```
Auto-merging includes/header.php
CONFLICT (content): Merge conflict in includes/header.php
Automatic merge failed; fix conflicts and then commit the result.
```

**File sẽ có dạng:**

```php
<h1>
<<<<<<< HEAD
Tour Du Lịch Việt Nam
=======
Khám Phá Việt Nam
>>>>>>> main
</h1>
```

| Ký hiệu | Ý nghĩa |
|---|---|
| `<<<<<<< HEAD` | Code của **bạn** (nhánh hiện tại) |
| `=======` | Ranh giới |
| `>>>>>>> main` | Code từ nhánh **đang merge vào** |

**Cách xử lý:**

1. Mở file, **xóa** các dòng `<<<<<<<`, `=======`, `>>>>>>>`
2. Giữ lại nội dung đúng (của bạn, của họ, hoặc kết hợp cả hai nếu nhóm thống nhất)
3. Lưu file và commit:

```bash
# Sau khi sửa tay xong conflict
git add includes/header.php
git commit -m "fix: giải quyết conflict tiêu đề header"
```

**Chọn nhanh — giữ toàn bộ phía mình hoặc phía họ:**

```bash
# Giữ phiên bản của BẠN (nhánh hiện tại)
git checkout --ours includes/header.php

# Giữ phiên bản từ nhánh ĐANG MERGE (ví dụ main)
git checkout --theirs includes/header.php

git add includes/header.php
git commit -m "fix: giải quyết conflict header"
```

---

### Tình huống 2: Hai người sửa các dòng khác nhau trong cùng file

**Ví dụ:** Trong `public/css/style.css`

- Bạn sửa màu nút (dòng 50)
- Đồng đội sửa font chữ (dòng 120)

→ Git **thường tự merge được**, không conflict.

**Nếu vẫn conflict** (cùng vùng code gần nhau): xử lý giống Tình huống 1.

---

### Tình huống 3: Một người sửa file, người kia xóa file

```bash
CONFLICT (modify/delete): readme.md deleted in main and modified in HEAD
```

**Giải quyết:**

```bash
# Muốn GIỮ file (giữ bản của bạn)
git add readme.md

# Muốn XÓA file (theo main)
git rm readme.md

git commit -m "fix: giải quyết conflict modify/delete readme.md"
```

---

### Tình huống 4: Conflict khi rebase

Bạn dùng `git rebase main` trên nhánh feature và bị conflict.

```bash
# 1. Sửa conflict trong file (giống trên)
# 2. Đánh dấu đã xử lý
git add ten-file-conflict.php

# 3. Tiếp tục rebase
git rebase --continue

# Nếu muốn HỦY rebase, quay về trạng thái cũ
git rebase --abort
```

---

### Tình huống 5: Conflict khi pull — chưa commit thay đổi local

```bash
error: Your local changes would be overwritten by merge.
Please commit your changes or stash them before you merge.
```

**Cách 1 — Commit trước rồi pull:**

```bash
git add .
git commit -m "wip: lưu tạm công việc"
git pull origin main
```

**Cách 2 — Stash (cất tạm, chưa commit):**

```bash
git stash                  # Cất thay đổi tạm
git pull origin main       # Pull code mới
git stash pop              # Lấy lại thay đổi → có thể conflict, xử lý như trên
```

---

### Tình huống 6: Cùng thêm 1 dòng vào cuối file

**Ví dụ:** Cả hai thêm comment vào cuối `Dockerfile`.

Git có thể merge được nếu 2 dòng **khác nội dung**. Nếu **trùng hệt** hoặc cùng vị trí → conflict, xử lý bằng cách giữ 1 dòng hoặc gộp 2 comment.

---

### Quy trình giải conflict (tóm tắt)

```
git pull origin main     → báo conflict
        ↓
Mở file, tìm <<<<<<< ======= >>>>>>>
        ↓
Sửa nội dung, xóa marker conflict
        ↓
git add <file-đã-sửa>
        ↓
git commit               (merge)  hoặc  git rebase --continue  (rebase)
```

### Lệnh hữu ích khi conflict

```bash
git status                    # Xem file nào đang conflict
git diff                      # Xem chi tiết conflict
git merge --abort             # Hủy merge, quay lại trước khi merge
git rebase --abort            # Hủy rebase
git log --merge               # Xem commit gây conflict
git checkout --ours <file>      # Giữ bản của nhánh hiện tại
git checkout --theirs <file>    # Giữ bản từ nhánh đang merge/rebase
```

### Công cụ hỗ trợ (tùy chọn)

- **VS Code / Cursor:** mở file conflict → chọn *Accept Current* / *Accept Incoming* / *Accept Both*
- **Merge tool:** `git mergetool`

---

## Checklist trước khi push

- [ ] Đang ở **nhánh riêng**, không phải `main`
- [ ] Đã `git pull origin main` (hoặc rebase) để đồng bộ
- [ ] `git status` sạch hoặc chỉ còn file cần commit
- [ ] Message commit rõ ràng
- [ ] Không commit file nhạy cảm (`.env`, mật khẩu)

---

## Tài liệu tham khảo trong dự án

- `readme.md` — Hướng dẫn triển khai & ôn vấn đáp (có mục Git)
- `HUONG_DAN_CHAY_DU_AN.md` — Cách chạy dự án local

---

*Cập nhật: thực hành Git — dự án TourDuLich*
