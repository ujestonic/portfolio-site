import React, { useEffect, useMemo, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import PostCard from '../components/PostCard';
import posts from '../data/posts';
import { setMetaDescription, setTitle } from '../utils/seo';

const Search: React.FC = () => {
  const [params, setParams] = useSearchParams();
  const baslangic = params.get('q') || '';
  const [sorgu, setSorgu] = useState(baslangic);

  useEffect(() => {
    setTitle('Arama | EkipBul Blog');
    setMetaDescription('Blog yazılarında arama yapın ve ilgilendiğiniz içeriklere hızla ulaşın.');
  }, []);

  const sonuc = useMemo(() => {
    if (!sorgu.trim()) return [];
    const kelime = sorgu.toLowerCase();
    return posts.filter((p) =>
      [p.title, p.excerpt, p.content].some((alan) => alan.toLowerCase().includes(kelime))
    );
  }, [sorgu]);

  const formGonder = (e: React.FormEvent) => {
    e.preventDefault();
    const yeni = sorgu.trim();
    setParams(yeni ? { q: yeni } : {});
  };

  useEffect(() => {
    const urlSorgu = params.get('q') || '';
    setSorgu(urlSorgu);
  }, [params]);

  return (
    <div className="kapsayici sayfa">
      <div className="bolum-baslik">
        <div>
          <p className="etiket">Keşfet</p>
          <h1>Arama</h1>
        </div>
      </div>

      <form className="arama-formu" onSubmit={formGonder} role="search" aria-label="Blog arama">
        <label className="gizli" htmlFor="arama">Arama</label>
        <input
          id="arama"
          type="search"
          placeholder="Yazı, konu veya etiket ara"
          value={sorgu}
          onChange={(e) => setSorgu(e.target.value)}
        />
        <button type="submit" className="buton">Ara</button>
      </form>

      {sorgu && (
        <p className="arama-sonuc">“{sorgu}” için {sonuc.length} sonuç bulundu.</p>
      )}

      <div className="grid">
        {sonuc.map((post) => (
          <PostCard key={post.id} post={post} />
        ))}
      </div>
    </div>
  );
};

export default Search;
