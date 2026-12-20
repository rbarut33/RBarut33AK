# RBarut33AK – Aktarma ve Kurulum Aracı

RBarut33AK, desteklenen web platformlarının tam kurulum paketlerini hedef sunucuya aktarmayı kolaylaştıran PHP tabanlı bir araçtır. Platform seçimi kategori sütunları hâlinde gösterilir; her kategorideki platformlar dikey sıralanır.

## Desteklenen platformlar

### CMS
- WordPress
- Drupal
- Joomla
- ProcessWire

### Blog
- Grav

### Forum
- phpBB

### Ticaret
- PrestaShop
- OpenCart

### Eğitim
- Moodle

Listede yalnızca mevcut kurulum akışında paket aktarımı tanımlanmış platformlar yer alır. Yeni platformlar, ZIP paketi ve kurulum doğrulama adımları araca eklendikten sonra destek listesine alınır.

## Kullanım

1. `rbarut33ak.php` dosyasını sitenin yayın dizinine yükleyin.
2. `https://alanadiniz.com/rbarut33ak.php` adresini açın.
3. Kategori sütunlarından bir platform seçin.
4. Platform açıklamasını ve paket/sürüm bilgisini inceleyin.
5. Sunucu ön kontrollerini tamamlayın ve aktarımı başlatın.
6. Dosyalar aktarıldıktan sonra ilgili platformun kendi kurulum sihirbazını açın.

## Kurulum ve kaldırma

- Araç, kurulum öncesinde sunucu koşullarını ve paket kaynağı bağlantısını kontrol eder.
- Kurulu platform algılanırsa yalnızca o platform için kaldırma seçeneği etkinleştirilir.
- Kaldırma işlemi ayrıca onay ister.
- Kurulum aracı kendi PHP dosyasını kaldırma sırasında korur.
- Mevcut dosyaların üzerine yazmamak esas alınır.

## Teknik gereksinimler

- PHP 8.3 veya üzeri
- PHP cURL uzantısı
- PHP ZipArchive uzantısı
- Hedef yayın dizinine yazma izni
- Platform paketini indirebilecek sunucu bağlantısı

Platformların kendi veritabanı ve sunucu gereksinimleri ayrıca karşılanmalıdır. Moodle için veri dizini yayın dizininin dışında tutulmalıdır.

## Dağıtım

Güncel kurulum dosyası [GitHub Releases](https://github.com/rbarut33/RBarut33AK/releases) bölümünde yayımlanır.
