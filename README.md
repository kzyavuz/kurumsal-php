# 🚀 Kurumsal PHP Projesi - README

## 📋 Proje Özeti

**Kurumsal-level PHP projesi** Repository Pattern ile geliştirilmiş. Admin paneli modüler yapıda, tüm veriler Repositories aracılığıyla yönetiliyor.

---

## ✨ Temel Özellikler

### 🏗️ Mimarisi
- **Repository Pattern** - Tüm veritabanı işlemleri merkezi
- **Modüler Yapı** - Her özellik kendi klasöründe
- **ImageUploadTrait** - Otomatik resim yükleme ve silme
- **Transaction Support** - Veri tutarlılığı
- **Mass Assignment** - Fillable ile güvenli update

### 📁 Dizin Yapısı

```
kurumsal-php/
├── admin/                    ← Yönetim paneli (modüler)
│   ├── auth/                 ← Giriş/Çıkış
│   │   ├── login.php
│   │   ├── signup.php
│   │   └── actions/
│   ├── blog/, category/, ... ← Her modülün kendi klasörü
│   ├── partials/             ← Header/Footer
│   └── dashboard.php
├── public/                   ← Ziyaretçi alanı
│   ├── index.php
│   ├── blog.php
│   └── assets/
├── core/                     ← Repository Pattern
│   ├── BaseRepository.php    ← 20+ CRUD metodu
│   ├── ImageUploadTrait.php  ← Resim işlemleri
│   └── *Repository.php       ← 8 specialized repository
├── app/                      ← Uygulama mantığı
│   ├── auth.php
│   ├── config.php
│   ├── database.php
│   └── functions.php
└── README.md (bu dosya)
```

---

## 🔐 Admin Giriş

### Login Detayları
- **URL:** `/admin/auth/login.php`
- **Email:** Konfigürasyonda tanımlı (default: admin@example.com)
- **Şifre:** Konfigürasyonda tanımlı

### İşlemler
- **Giriş:** `/admin/auth/actions/login.php`
- **Çıkış:** `/admin/auth/actions/logout.php`
- **Kayıt:** `/admin/auth/signup.php`

---

## 📦 Admin Modülleri

| Modül | URL | İşlevler |
|-------|-----|----------|
| **Blog** | `/admin/blog/` | Yazı ekle/düzenle/sil (resim) |
| **Category** | `/admin/category/` | Kategori yönetimi |
| **Service** | `/admin/service/` | Hizmet yönetimi |
| **Slider** | `/admin/slider/` | Slider yönetimi (resim) |
| **Gallery** | `/admin/gallery/` | Galeri (otomatik) |
| **Contact** | `/admin/contact/` | Mesaj yönetimi |
| **Settings** | `/admin/settings/` | Site ayarları |
| **About** | `/admin/about/` | Hakkımızda içeriği |

Tüm modüller şu yapıya sahip:
```
modül/
├── list.php      ← Listeleme
├── form.php      ← Form (varsa)
└── actions/
    ├── save.php  ← Kaydetme (varsa)
    └── delete.php ← Silme (varsa)
```

---

## 🎨 Repository Pattern

### Temel Kullanım

```php
// Initialize
global $db;
$blogRepo = new BlogRepository($db);

// CRUD İşlemleri
$all = $blogRepo->all();
$one = $blogRepo->find($id);
$blogRepo->create($data);
$blogRepo->update($id, $data);
$blogRepo->delete($id);

// Resim ile
$blogRepo->setUploadDir(__DIR__ . '/uploads/');
$id = $blogRepo->createWithImage($data, $_FILES['image']);
$blogRepo->updateWithImage($id, $data, $_FILES['image']);
$blogRepo->deleteWithImage($id);  // Resim auto cleanup

// Filtreleme
$active = $blogRepo->where('is_active', 1);
$search = $blogRepo->search('keyword');
$ordered = $blogRepo->getOrdered();
```

### 8 Repository Sınıfı
1. **BlogRepository** - Blog yazıları (resim desteği)
2. **CategoryRepository** - Kategoriler
3. **ServiceRepository** - Hizmetler
4. **SliderRepository** - Slider'lar (resim)
5. **GalleryRepository** - Galeri (auto)
6. **ContactRepository** - İletişim mesajları
7. **SettingsRepository** - Site ayarları
8. **AboutRepository** - Hakkımızda

### BaseRepository (20+ Metod)
```php
all($order)              // Tüm kayıtlar
find($id)               // Bir kayıt bul
create($data)           // Yeni kayıt
update($id, $data)      // Güncelle
delete($id)             // Sil
where($col, $value)     // Filtreleme
whereIn($col, $values)  // Array filtreleme
search($query)          // Arama
paginate($page, $limit) // Sayfalama
count()                 // Toplam sayı
// ... ve daha fazlası
```

---

## 🖼️ Resim Yönetimi

### ImageUploadTrait Özellikleri

✅ **Otomatik validasyon**
- MIME type kontrolü
- Dosya boyutu limiti
- Uzantı whitelist

✅ **Güvenli yükleme**
- Unique filename üretimi
- Klasör otomatik oluşturma
- Error handling

✅ **Otomatik temizleme**
- `deleteWithImage()` - Resim silme
- `updateWithImage()` - Eski resim sil, yenisini yükle

---

## 🔧 Kurulum

### 1. Veritabanı
```sql
// database.sql dosyasını import et
mysql -u root kurumsal < database.sql
```

### 2. Konfigürasyon
```php
// app/config.php'yi düzenle
'database' => [
    'host' => 'localhost',
    'name' => 'kurumsal',
    'user' => 'root',
    'password' => ''
]
```

### 3. Admin Giriş
- Email: `app/config.php` içinde tanımlı
- Şifre: Hash olarak kaydedilmiş

---

## 📊 Güvenlik

✅ **SQL Injection Prevention** - Prepared statements
✅ **Mass Assignment** - Fillable property
✅ **XSS Protection** - `e()` fonksiyonu
✅ **Password Hashing** - `password_hash()` / `password_verify()`
✅ **Session Management** - Secure cookies
✅ **File Upload** - MIME/Size/Extension validation
✅ **OWASP Compliance** - Standartları takip ediyor

---

## 🚀 Yeni Modül Ekleme

```
1. admin/yeni_modul/ klasörü oluştur
2. list.php, form.php dosyalarını ekle
3. actions/save.php, delete.php ekle
4. core/YeniModulRepository.php oluştur
5. admin/partials/header.php'ye menu linki ekle
```

---

## 📈 Proje Metrikleri

| Metrik | Durum |
|--------|-------|
| **Repository Coverage** | 100% ✅ |
| **Modüler Yapı** | 8 modül ✅ |
| **Image Upload** | Auto handling ✅ |
| **Security** | OWASP ✅ |
| **Documentation** | Kapsamlı ✅ |
| **Production Ready** | Evet ✅ |

---

## 🎯 İçindekiler

### Core
- `core/BaseRepository.php` - 20+ CRUD metodu
- `core/ImageUploadTrait.php` - Resim işlemleri
- 8 x `Repository.php` - Specialized repositories

### Admin Modülleri
- `admin/auth/` - Giriş/Çıkış/Kayıt
- `admin/blog/` - Blog yazıları
- `admin/category/` - Kategoriler
- `admin/service/` - Hizmetler
- `admin/slider/` - Slider'lar
- `admin/gallery/` - Galeri
- `admin/contact/` - İletişim
- `admin/settings/` - Ayarlar
- `admin/about/` - Hakkımızda

### Public Pages
- `public/index.php` - Anasayfa
- `public/blog.php` - Blog listesi
- `public/service.php` - Hizmet detayı
- `public/services.php` - Hizmetler
- `public/gallery.php` - Galeri
- `public/contact.php` - İletişim formu
- `public/about.php` - Hakkımızda

### App
- `app/auth.php` - Kimlik doğrulama
- `app/config.php` - Konfigürasyon
- `app/database.php` - PDO bağlantısı
- `app/functions.php` - Yardımcı fonksiyonlar
- `app/csrf.php` - CSRF token'ları

---

## 💡 Özet

✨ **Kurumsal-level PHP projesi**
- Repository Pattern ile geliştirilmiş
- Modüler admin paneli
- Otomatik resim yönetimi
- Güvenli ve ölçeklenebilir
- Production ready

**Hızlı başlamak için `/admin/auth/login.php` sayfasına git!**

---

**Version:** 2.0 | **Last Updated:** Aralık 2025
