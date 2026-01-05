import React, { useState } from 'react';
import { Link, NavLink } from 'react-router-dom';

const Navbar: React.FC = () => {
  const [acik, setAcik] = useState(false);

  const toggleMenu = () => {
    setAcik((onceki) => !onceki);
  };

  const closeMenu = () => setAcik(false);

  return (
    <nav className="navbar" aria-label="Ana menü">
      <button
        className="hamburger"
        aria-label="Menüyü aç"
        aria-expanded={acik}
        onClick={toggleMenu}
      >
        <span></span>
        <span></span>
        <span></span>
      </button>
      <ul className={`menu ${acik ? 'acik' : ''}`}>
        <li>
          <NavLink to="/" onClick={closeMenu} className={({ isActive }) => (isActive ? 'aktif' : undefined)}>
            Ana Sayfa
          </NavLink>
        </li>
        <li>
          <NavLink to="/blog" onClick={closeMenu} className={({ isActive }) => (isActive ? 'aktif' : undefined)}>
            Blog
          </NavLink>
        </li>
        <li>
          <NavLink to="/arama" onClick={closeMenu} className={({ isActive }) => (isActive ? 'aktif' : undefined)}>
            Arama
          </NavLink>
        </li>
        <li>
          <Link to="/" className="buton buton-ince" onClick={closeMenu}>
            Abone Ol
          </Link>
        </li>
      </ul>
    </nav>
  );
};

export default Navbar;
