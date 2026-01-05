import React, { useEffect } from 'react';
import { Link } from 'react-router-dom';
import PostCard from '../components/PostCard';
import posts from '../data/posts';
import { setMetaDescription, setTitle } from '../utils/seo';

const Home: React.FC = () => {
  useEffect(() => {
    setTitle('Ana Sayfa | EkipBul Blog');
    setMetaDescription('Temizlik, ev yaşamı ve pratik rehberler için özenle seçilmiş içerikler.');
  }, []);

  const oneCikanlar = posts.filter((p) => p.featured).slice(0, 3);
  const enYeniler = [...posts]
    .sort((a, b) => new Date(b.publishedAt).getTime() - new Date(a.publishedAt).getTime())
    .slice(0, 6);
  const kategoriler = Array.from(new Map(posts.map((p) => [p.category.slug, p.category])).values());

  return (
    <div className="kapsayici sayfa">
      <section className="kahraman">
        <div>
          <p className="etiket">EkipBul Blog</p>
          <h1>Temiz, düzenli ve rahat bir ev için pratik rehberler</h1>
          <p>
            Ev yaşamını kolaylaştıran ipuçları, detaylı temizlik rehberleri ve sürdürülebilir alışkanlıklarla dolu
            güncel yazılar.
          </p>
          <div className="butonlar">
            <Link to="/blog" className="buton">Tüm Yazılar</Link>
            <Link to="/arama" className="buton buton-ince">Ara</Link>
          </div>
        </div>
      </section>

      <section className="bolum">
        <div className="bolum-baslik">
          <h2>Öne Çıkanlar</h2>
          <Link to="/blog" className="baglanti">Tümünü Gör</Link>
        </div>
        <div className="grid">
          {oneCikanlar.map((post) => (
            <PostCard key={post.id} post={post} />
          ))}
        </div>
      </section>

      <section className="bolum">
        <div className="bolum-baslik">
          <h2>En Yeni Yazılar</h2>
        </div>
        <div className="grid">
          {enYeniler.map((post) => (
            <PostCard key={post.id} post={post} />
          ))}
        </div>
      </section>

      <section className="bolum">
        <div className="bolum-baslik">
          <h2>Kategoriler</h2>
        </div>
        <div className="kategori-listesi">
          {kategoriler.map((kategori) => (
            <Link key={kategori.slug} to={`/kategori/${kategori.slug}`} className="kategori-kart">
              <span>{kategori.name}</span>
              <span aria-hidden>→</span>
            </Link>
          ))}
        </div>
      </section>
    </div>
  );
};

export default Home;
