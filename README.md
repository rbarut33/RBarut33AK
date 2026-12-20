# RBarut33AK – Aktarma ve Kurulum Aracı

Bağımsız PHP kurulum aracı. Dosyayı hedef sitenin yayın dizinine **rbarut33ak.php** adıyla yükleyin ve tarayıcıdan açın.

## Desteklenen platformlar

Platformlar, kullanım amacına göre kişiselden topluluk sistemlerine doğru sıralanır:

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

## Kullanım

1. `rbarut33ak.php` dosyasını hedef sitenin yayın dizinine yükleyin.
2. Tarayıcıdan `https://alanadiniz.com/rbarut33ak.php` adresini açın.
3. Platform kategorilerinden yüklemek istediğiniz sistemi seçin.
4. Araç sunucu kontrollerini yapar ve seçilen platformun paketini indirerek dosyaları aktarır.
5. Aktarım tamamlandığında platformun kendi web kurulum sihirbazını açın.

Kurulu bir platform algılanırsa yalnızca o platformun kartı etkin kalır. Kartı seçtiğinizde kaldırma işlemi için ayrıca onay istenir. Araç, kurulum sırasında mevcut dosyaların üzerine yazmaz ve kaldırma sırasında kendi `rbarut33ak.php` dosyasını korur.

## Önemli notlar

- Moodle, güvenlik nedeniyle yayın dizininin dışında bir veri dizini gerektirir. Kurulum sihirbazında veri dizini yolunu belirtin.
- Platformların veritabanı, PHP uzantısı ve sunucu gereksinimleri ilgili platformun kendi kurulum sihirbazında ayrıca denetlenir.
- CV/portföy ve sayfa oluşturucu olarak araştırılan bazı projeler Node.js veya Docker gerektirdiğinden bu PHP kurulum aracının desteklenen platform listesine eklenmemiştir. Çalıştırma ortamı desteklenmeden kurulum seçeneği olarak sunulmaz.
- Her platformun tüm hosting türlerinde çalıştığı varsayılmamalıdır; sunucu ön kontrolleri ve platformun kendi kurulum ekranı esas alınmalıdır.
