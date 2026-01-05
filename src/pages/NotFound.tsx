import React, { useEffect } from 'react';
import { Link } from 'react-router-dom';
import { setMetaDescription, setTitle } from '../utils/seo';

const NotFound: React.FC = () => {
  useEffect(() => {
    setTitle('Sayfa Bulunamadı | EkipBul Blog');
    setMetaDescription('Aradığınız sayfa bulunamadı. Ana sayfaya dönebilir veya blogu keşfedebilirsiniz.');
  }, []);

  return (
    <div className="kapsayici sayfa merkezli">
      <h1>Sayfa bulunamadı</h1>
      <p>Üzgünüz, aradığınız sayfaya şu anda ulaşılamıyor.</p>
      <div className="butonlar">
        <Link to="/" className="buton">Ana sayfa</Link>
        <Link to="/blog" className="buton buton-ince">Blog</Link>
      </div>
    </div>
  );
};

export default NotFound;
