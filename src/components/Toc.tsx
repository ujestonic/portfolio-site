import React from 'react';
import { TocItem } from '../utils/toc';

interface Props {
  items: TocItem[];
}

const Toc: React.FC<Props> = ({ items }) => {
  if (!items.length) return null;

  return (
    <nav className="toc" aria-label="İçindekiler">
      <h2>İçindekiler</h2>
      <ul>
        {items.map((item) => (
          <li key={item.id} className={`seviye-${item.level}`}>
            <a href={`#${item.id}`}>{item.text}</a>
          </li>
        ))}
      </ul>
    </nav>
  );
};

export default Toc;
