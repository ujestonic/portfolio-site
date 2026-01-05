import React from 'react';
import { Outlet } from 'react-router-dom';
import Header from '../components/Header';
import Footer from '../components/Footer';

const MainLayout: React.FC = () => {
  return (
    <div className="uygulama">
      <a className="skip-link" href="#icerik">İçeriğe atla</a>
      <Header />
      <main id="icerik" className="icerik">
        <Outlet />
      </main>
      <Footer />
    </div>
  );
};

export default MainLayout;
