import React from 'react';
import Navbar from './Navbar';

const Header: React.FC = () => {
  return (
    <header className="ust"> 
      <div className="kapsayici ust-icerik">
        <div className="logo" aria-label="EkipBul Blog logosu">EkipBul Blog</div>
        <Navbar />
      </div>
    </header>
  );
};

export default Header;
