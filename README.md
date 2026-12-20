# RBarut33AK – Aktarma ve Kurulum Aracı

RBarut33AK, farklı içerik yönetimi ve web sitesi platformlarının kurulum dosyalarını sunucuya aktarmayı kolaylaştırmak amacıyla hazırlanmış bağımsız bir PHP aracıdır. Araç, hedef sunucuda çalışır; kullanıcının seçtiği platformun kurulum paketini edinir, sunucu koşullarını kontrol eder ve dosyaları ilgili dizine aktarır.

RBarut33AK bir içerik yönetim sistemi veya hosting hizmeti değildir. Desteklenen platformların ilk dosya aktarımını ve kurulum sürecine geçişi kolaylaştıran bir yardımcı kurulum aracıdır. Dosya aktarımından sonra ilgili platformun kendi web tabanlı kurulum sihirbazı kullanılır.

## Ne işe yarar?

- Desteklenen platformları tek bir kurulum arayüzünden seçmenizi sağlar.
- Seçilen platformun kurulum paketini indirerek hedef sunucuya aktarır.
- İşlem öncesinde gerekli temel sunucu kontrollerini gerçekleştirir.
- Kurulum tamamlandığında ilgili platformun kendi kurulum ekranına geçiş yapılmasını sağlar.
- Desteklenen bir platformun zaten kurulu olduğunu algıladığında yalnızca ilgili platform kartını etkin bırakır.
- Mevcut dosyaların üzerine yazmadan aktarım yapmayı esas alır.
- Kaldırma işlemi başlatıldığında ayrıca kullanıcı onayı ister ve aracın kendi kurulum dosyasını korur.

## Desteklenen platformlar

Platformlar, kullanım amaçlarına göre gruplandırılmıştır.

### CV ve kişisel tanıtım
- Grav
- ProcessWire
- WordPress

### Kurumsal ve içerik yönetimi
- DropAll
- Joomla

### Ticaret
- OpenCart
- PrestaShop

### Eğitim
- Moodle

### Topluluk ve forum
- phpBB

Destek listesi, aracın mevcut sürümünde kurulum akışı tanımlanmış platformları gösterir. Bir platformun listede bulunması, her hosting veya sunucu yapılandırmasında koşulsuz çalışacağı anlamına gelmez. Sunucu ön kontrolleri ve ilgili platformun kendi kurulum ekranındaki gereksinimler dikkate alınmalıdır.

## Genel kullanım

1. RBarut33AK kurulum dosyasını hedef sitenin yayın dizinine yükleyin.
2. Tarayıcıdan dosyanın adresini açın: `https://alanadiniz.com/rbarut33ak.php`
3. Kurmak istediğiniz platformu ilgili kategori içerisinden seçin.
4. Araç tarafından sunulan sunucu kontrollerini ve işlem bilgilerini inceleyin.
5. Aktarım işlemini başlatın ve tamamlanmasını bekleyin.
6. Dosya aktarımı tamamlandığında ilgili platformun kendi web kurulum sihirbazına geçin.
7. Platformun istediği veritabanı ve diğer kurulum bilgilerini kendi kurulum ekranında tamamlayın.

## Kurulum ve kaldırma davranışı

- Araç, kurulum sırasında hedef dizindeki mevcut dosyaların üzerine yazmamayı esas alır.
- Desteklenen bir platformun kurulu olduğu algılanırsa arayüzde yalnızca o platformun kartı etkin kalır.
- Kurulu platformun kartı üzerinden kaldırma işlemi seçildiğinde işlem öncesinde ayrıca onay istenir.
- Kaldırma işlemi, aracın kendi `rbarut33ak.php` dosyasını korur.
- İşlem adımları ve sunucu koşulları, kullanılan hosting ortamına göre değişebilir.

## Sunucu ve platform gereksinimleri

- Aracın çalışması için hedef sunucuda PHP desteği bulunmalıdır.
- Platformların ihtiyaç duyduğu veritabanı, PHP sürümü, PHP uzantıları, dosya izinleri ve diğer sunucu gereksinimleri platformdan platforma farklılık gösterebilir.
- Moodle, güvenlik gereği yayın dizininin dışında bir veri dizini gerektirir. Moodle kurulum sihirbazında uygun veri dizini yolunu belirtin.
- CV/portföy veya sayfa oluşturucu olarak değerlendirilen bazı projeler Node.js ya da Docker gibi farklı çalışma ortamları gerektirdiğinden, mevcut PHP kurulum akışına dahil edilmemiştir.

## Ayrıntılı kullanım rehberi

RBarut33AK'nın ekranları, işlem adımları, desteklenen platformlar ve kullanım ayrıntıları hakkında hazırlanacak makale bu bölümden duyurulacaktır.

**Ayrıntılı makale:** Bağlantı, makalenin başlığı ve yayın adresi kesinleştirildiğinde eklenecektir.

## Sürüm ve dağıtım

Kurulum aracının indirilebilir dağıtım dosyası GitHub Releases bölümünde yayımlanır. Depodaki bu README dosyası aracın amacı, özellikleri, desteklenen platformları ve genel kullanım bilgilerini açıklar.

[GitHub Releases – RBarut33AK](https://github.com/RBarut33/RBarut33AK/releases)
