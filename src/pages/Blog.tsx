import React, { useEffect, useMemo, useState } from 'react';
import PostCard from '../components/PostCard';
import Pagination from '../components/Pagination';
import posts from '../data/posts';
import { setMetaDescription, setTitle } from '../utils/seo';

const SAYFA_BOYUTU = 6;

const Blog: React.FC = () => {
  const [seciliKategori, setSeciliKategori] = useState('');
  const [sayfa, setSayfa] = useState(1);

  useEffect(() => {
    setTitle('Blog | EkipBul Blog');
    setMetaDescription('Temizlik, ev yaşamı ve ipuçları kategorilerinde en yeni blog yazıları.');
  }, []);

  const kategoriler = useMemo(
    () => Array.from(new Map(posts.map((p) => [p.category.slug, p.category])).values()),
    []
  );

  const filtrelenmis = useMemo(() => {
    const sirali = [...posts].sort(
      (a, b) => new Date(b.publishedAt).getTime() - new Date(a.publishedAt).getTime()
    );
    if (!seciliKategori) return sirali;
    return sirali.filter((p) => p.category.slug === seciliKategori);
  }, [seciliKategori]);

  const toplamSayfa = Math.ceil(filtrelenmis.length / SAYFA_BOYUTU) || 1;
  const baslangic = (sayfa - 1) * SAYFA_BOYUTU;
  const gosterilen = filtrelenmis.slice(baslangic, baslangic + SAYFA_BOYUTU);

  useEffect(() => {
    setSayfa(1);
  }, [seciliKategori]);

  return (
    <div className="kapsayici sayfa">
      <div className="bolum-baslik aralik">
        <div>
          <p className="etiket">Tüm Yazılar</p>
          <h1>Blog</h1>
        </div>
        <label className="secim-etiket">
          <span className="gizli">Kategori seç</span>
          <select
            value={seciliKategori}
            onChange={(e) => setSeciliKategori(e.target.value)}
            aria-label="Kategori filtresi"
          >
            <option value="">Tümü</option>
            {kategoriler.map((kategori) => (
              <option key={kategori.slug} value={kategori.slug}>
                {kategori.name}
              </option>
            ))}
          </select>
        </label>
      </div>

      <div className="grid">
        {gosterilen.map((post) => (
          <PostCard key={post.id} post={post} />
        ))}
      </div>

      <Pagination currentPage={sayfa} totalPages={toplamSayfa} onPageChange={setSayfa} />
    </div>
  );
};

export default Blog;
