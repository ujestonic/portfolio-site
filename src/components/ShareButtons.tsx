import React from 'react';

interface Props {
  url: string;
  title: string;
}

const ShareButtons: React.FC<Props> = ({ url, title }) => {
  const encodedUrl = encodeURIComponent(url);
  const encodedTitle = encodeURIComponent(title);

  const links = {
    whatsapp: `https://wa.me/?text=${encodedTitle}%20${encodedUrl}`,
    x: `https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}`,
    facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`,
    linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}`,
  };

  return (
    <div className="paylasim" aria-label="Paylaşım seçenekleri">
      <a href={links.whatsapp} target="_blank" rel="noreferrer" className="buton buton-ince">
        WhatsApp
      </a>
      <a href={links.x} target="_blank" rel="noreferrer" className="buton buton-ince">
        X
      </a>
      <a href={links.facebook} target="_blank" rel="noreferrer" className="buton buton-ince">
        Facebook
      </a>
      <a href={links.linkedin} target="_blank" rel="noreferrer" className="buton buton-ince">
        LinkedIn
      </a>
    </div>
  );
};

export default ShareButtons;
