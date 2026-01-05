import React from 'react';
import { Link } from 'react-router-dom';

const Footer: React.FC = () => {
  return (
    <footer className="alt">
      <div className="kapsayici alt-icerik">
        <div>
          <h3>EkipBul Blog</h3>
          <p>Temiz, düzenli ve pratik bir yaşam için güncel öneriler.</p>
        </div>
        <div className="alt-linkler">
          <Link to="/blog">Blog</Link>
          <Link to="/arama">Arama</Link>
          <a href="#icerik">Yukarı çık</a>
        </div>
      </div>
      <div className="alt-alt">© {new Date().getFullYear()} EkipBul. Tüm hakları saklıdır.</div>
    </footer>
  );
};

export default Footer;
