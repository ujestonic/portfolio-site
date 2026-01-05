import React, { useEffect } from 'react';
import { useParams } from 'react-router-dom';
import PostCard from '../components/PostCard';
import posts from '../data/posts';
import { setMetaDescription, setTitle } from '../utils/seo';

const Category: React.FC = () => {
  const { slug } = useParams();
  const kategoriBilgisi = posts.find((p) => p.category.slug === slug)?.category;
  const filtrelenmis = posts
    .filter((p) => p.category.slug === slug)
    .sort((a, b) => new Date(b.publishedAt).getTime() - new Date(a.publishedAt).getTime());

  useEffect(() => {
    const baslik = kategoriBilgisi ? `${kategoriBilgisi.name} | EkipBul Blog` : 'Kategori Bulunamadı | EkipBul Blog';
    setTitle(baslik);
    setMetaDescription(
      kategoriBilgisi
        ? `${kategoriBilgisi.name} kategorisindeki en güncel yazılar.`
        : 'Aradığınız kategori bulunamadı.'
    );
  }, [kategoriBilgisi]);

  if (!kategoriBilgisi) {
    return (
      <div className="kapsayici sayfa">
        <h1>Kategori bulunamadı</h1>
        <p>Bu kategori mevcut değil. Diğer yazılarımıza göz atabilirsiniz.</p>
      </div>
    );
  }

  return (
    <div className="kapsayici sayfa">
      <div className="bolum-baslik">
        <div>
          <p className="etiket">Kategori</p>
          <h1>{kategoriBilgisi.name}</h1>
        </div>
      </div>
      <div className="grid">
        {filtrelenmis.map((post) => (
          <PostCard key={post.id} post={post} />
        ))}
      </div>
    </div>
  );
};

export default Category;
