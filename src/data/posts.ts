import { Post } from '../types/Post';
import { slugify } from '../utils/slug';

const posts: Post[] = [
  {
    id: '1',
    title: 'Günlük Temizlik Planı: 20 Dakikada Düzenli Ev',
    slug: 'gunluk-temizlik-plani-20-dakikada-duzenli-ev',
    excerpt: 'Her gün 20 dakikada uygulanabilir kolay temizlik planıyla evi dağınıklıktan uzak tutun.',
    content: `
      <p>Kısa bir rutinle evinizi daima düzenli tutabilirsiniz. Bu plan, temposu yoğun olanlar için hazırlandı.</p>
      <h2>Başlamadan Önce Hazırlık</h2>
      <p>3 temel ekipman: mikrofiber bez, çok amaçlı sprey ve hızlı süpürge.</p>
      <h3>Listeni Yaz</h3>
      <p>Her odada 2 dakikadan fazla kalmayın; öncelik görünür yüzeyler.</p>
      <h2>Oda Oda İlerleme</h2>
      <ul>
        <li>Salon: sehpa ve TV ünitesi tozu.</li>
        <li>Mutfak: tezgah silme ve bulaşık makinesi kontrolü.</li>
        <li>Banyo: lavabo ve musluk parlatma.</li>
      </ul>
      <h3>Hızlı Kontrol</h3>
      <p>Çamaşır sepetini kontrol edin, fazla eşyaları sepetle toplayın.</p>
      <blockquote>Düzen, küçük adımlarla korunur.</blockquote>
    `,
    coverImage: '',
    author: { name: 'EkipBul Editör' },
    category: { name: 'Temizlik', slug: 'temizlik' },
    tags: [
      { name: 'rutin', slug: 'rutin' },
      { name: 'pratik', slug: 'pratik' },
    ],
    publishedAt: '2024-08-01',
    featured: true,
  },
  {
    id: '2',
    title: 'Mutfak Dolabı Düzenleme: Adım Adım Rehber',
    slug: 'mutfak-dolabi-duzenleme-adim-adim-rehber',
    excerpt: 'Dolap içlerini bölümlere ayırarak aradığınızı saniyeler içinde bulun.',
    content: `
      <p>Karışık dolaplar yemek hazırlarken zaman kaybettirir. Basit düzenleme ile hız kazanın.</p>
      <h2>Kategoriye Göre Ayırın</h2>
      <p>Baharat, bakliyat ve kahvaltılıkları ayrı raflarda tutun.</p>
      <h3>Şeffaf Kaplar Kullanın</h3>
      <p>Şeffaf kaplar stok kontrolünü kolaylaştırır.</p>
      <h2>Etiketleme Sistemi</h2>
      <p>Türkçe ve okunaklı etiketler hazırlayın; son kullanma tarihlerini ekleyin.</p>
      <h3>Haftalık Kontrol</h3>
      <p>Her hafta 5 dakikalık raf kontrolü, israfı azaltır.</p>
    `,
    coverImage: '',
    author: { name: 'Deniz Kara' },
    category: { name: 'Ev Yaşam', slug: 'ev-yasam' },
    tags: [
      { name: 'mutfak', slug: 'mutfak' },
      { name: 'organizasyon', slug: 'organizasyon' },
    ],
    publishedAt: '2024-07-20',
    featured: true,
  },
  {
    id: '3',
    title: 'Doğal Temizlik Malzemeleri ile Ferah Ev',
    slug: 'dogal-temizlik-malzemeleri-ile-ferah-ev',
    excerpt: 'Sirke, karbonat ve limonla etkili ve güvenli temizlik tüyoları.',
    content: `
      <p>Kimyasal kokulara veda etmek isteyenler için doğal çözümler.</p>
      <h2>Temel Karışımlar</h2>
      <p>1 ölçü sirke + 1 ölçü su: cam ve tezgah temizliği.</p>
      <h3>Ekstralar</h3>
      <p>Birkaç damla limon yağı, hoş koku sağlar.</p>
      <h2>Kullanım Alanları</h2>
      <ul>
        <li>Cam ve aynalar</li>
        <li>Mutfağın yağlı bölgeleri</li>
        <li>Banyo seramikleri</li>
      </ul>
      <h3>Dikkat Edilecekler</h3>
      <p>Mermer yüzeylerde sirke kullanmayın.</p>
    `,
    coverImage: '',
    author: { name: 'EkipBul Editör' },
    category: { name: 'Rehber', slug: 'rehber' },
    tags: [
      { name: 'dogal', slug: 'dogal' },
      { name: 'ipucu', slug: 'ipucu' },
    ],
    publishedAt: '2024-06-18',
    featured: true,
  },
  {
    id: '4',
    title: 'Minimalist Salon Kurulumu için 7 Adım',
    slug: 'minimalist-salon-kurulumu-icin-7-adim',
    excerpt: 'Daha az eşya, daha çok ferahlık. Salonunuzu sadeleştirmenin pratik adımları.',
    content: `
      <p>Minimalizm, yaşam alanlarını hafifletir ve zihni rahatlatır.</p>
      <h2>Renk Paleti</h2>
      <p>3 ana renk seçin: açık tonlar alanı genişletir.</p>
      <h3>Dokular</h3>
      <p>Doğal kumaşlar ve ahşap tonları sıcaklık katar.</p>
      <h2>Depolama Çözümleri</h2>
      <p>Gizli depolama içeren mobilyalar seçin.</p>
      <h3>Aydınlatma</h3>
      <p>Katmanlı ışık; zemin lamba, masa lambası ve spotlar.</p>
    `,
    coverImage: '',
    author: { name: 'Mina Uçar' },
    category: { name: 'Ev Yaşam', slug: 'ev-yasam' },
    tags: [
      { name: 'minimalist', slug: 'minimalist' },
      { name: 'tasarim', slug: 'tasarim' },
    ],
    publishedAt: '2024-05-10',
    featured: false,
  },
  {
    id: '5',
    title: 'Koltuk Lekelerini Çıkarma: Kumaşa Göre Çözüm',
    slug: 'koltuk-lekelerini-cikarma-kumasa-gore-cozum',
    excerpt: 'Pamuk, kadife ve suni deri koltuklar için leke çıkarma önerileri.',
    content: `
      <p>Her kumaş türü farklı bakım ister; doğru yöntemi bilmek koltuğun ömrünü uzatır.</p>
      <h2>Pamuklu Kumaş</h2>
      <p>Soğuk su ve nazik deterjanla tampon yapın.</p>
      <h3>Zor Lekeler</h3>
      <p>Karbonat ve su karışımıyla 10 dakika bekletin.</p>
      <h2>Kadife</h2>
      <p>Fırça yerine mikrofiber bez kullanın, bastırmadan silin.</p>
      <h3>Suni Deri</h3>
      <p>Sabunlu ılık su ve yumuşak bez, ardından kuru bezle parlatın.</p>
    `,
    coverImage: '',
    author: { name: 'Deniz Kara' },
    category: { name: 'Temizlik', slug: 'temizlik' },
    tags: [
      { name: 'leke', slug: 'leke' },
      { name: 'bakim', slug: 'bakim' },
    ],
    publishedAt: '2024-04-22',
    featured: false,
  },
  {
    id: '6',
    title: 'Balkon Bitkileri ile Küçük Bahçe',
    slug: 'balkon-bitkileri-ile-kucuk-bahce',
    excerpt: 'Küçük balkonlarda güneşe dayanıklı bitkilerle ferah bir köşe oluşturun.',
    content: `
      <p>Balkonunuzun yönü ve güneş alma süresi bitki seçiminde belirleyicidir.</p>
      <h2>Güneş Alan Balkon</h2>
      <p>Lavanta, biberiye ve sardunya gibi dayanıklı türler.</p>
      <h3>Gölgeli Balkon</h3>
      <p>Paşa kılıcı ve şeflera gibi düşük ışık seven bitkiler.</p>
      <h2>Sulama Düzeni</h2>
      <p>Damlama uçlu şişelerle eşit sulama sağlayın.</p>
      <h3>Toprak Seçimi</h3>
      <p>Drenajı yüksek, organik maddece zengin karışımlar kullanın.</p>
    `,
    coverImage: '',
    author: { name: 'Mina Uçar' },
    category: { name: 'İpuçları', slug: 'ipuclari' },
    tags: [
      { name: 'bitki', slug: 'bitki' },
      { name: 'balkon', slug: 'balkon' },
    ],
    publishedAt: '2024-03-15',
    featured: false,
  },
  {
    id: '7',
    title: 'Misafir Öncesi Hızlı Toparlama Listesi',
    slug: 'misafir-oncesi-hizli-toparlama-listesi',
    excerpt: '30 dakikada evi toparlamak için uygulanabilir adımlar.',
    content: `
      <p>Beklenmedik misafirlerde panik yaşamamak için bu adımları uygulayın.</p>
      <h2>Giriş ve Salon</h2>
      <p>Ayakkabıları düzenleyin, sehpa üstünü boşaltın.</p>
      <h3>Mutfak</h3>
      <p>Kirli bulaşıkları makineye yerleştirin, tezgahı silin.</p>
      <h2>Banyo</h2>
      <p>Lavaboyu durulayın, temiz havlu asın, koku spreyi sıkın.</p>
      <h3>Son Dokunuş</h3>
      <p>Pencere açıp havalandırın, loş bir aydınlatma seçin.</p>
    `,
    coverImage: '',
    author: { name: 'EkipBul Editör' },
    category: { name: 'İpuçları', slug: 'ipuclari' },
    tags: [
      { name: 'hazirlik', slug: 'hazirlik' },
      { name: 'checklist', slug: 'checklist' },
    ],
    publishedAt: '2024-02-05',
    featured: false,
  },
  {
    id: '8',
    title: 'Enerji Tasarruflu Ev Alışkanlıkları',
    slug: 'enerji-tasarruflu-ev-aliskanliklari',
    excerpt: 'Faturaları düşürmek ve çevreyi korumak için basit enerji tasarrufu önerileri.',
    content: `
      <p>Küçük değişiklikler bütçede büyük fark yaratabilir.</p>
      <h2>Aydınlatma Tercihleri</h2>
      <p>LED ampuller kullanın, gün ışığından maksimum yararlanın.</p>
      <h3>Akıllı Zamanlayıcılar</h3>
      <p>Priz zamanlayıcıları gereksiz enerji tüketimini azaltır.</p>
      <h2>Isı Kontrolü</h2>
      <p>Kapı altı süngerleriyle sıcaklık kaybını azaltın.</p>
      <h3>Elektronik Cihazlar</h3>
      <p>Stand-by modundaki cihazları prizden çekin.</p>
    `,
    coverImage: '',
    author: { name: 'Deniz Kara' },
    category: { name: 'Rehber', slug: 'rehber' },
    tags: [
      { name: 'enerji', slug: 'enerji' },
      { name: 'tasarruf', slug: 'tasarruf' },
    ],
    publishedAt: '2024-01-12',
    featured: false,
  },
];

// Otomatik slug doğrulama
posts.forEach((post) => {
  post.slug = slugify(post.slug || post.title);
});

export default posts;
