import { slugify } from './slug';

export type TocItem = {
  id: string;
  text: string;
  level: number;
};

export const buildToc = (html: string): { html: string; toc: TocItem[] } => {
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, 'text/html');
  const toc: TocItem[] = [];

  const basliklar = doc.querySelectorAll('h2, h3');
  basliklar.forEach((baslik, index) => {
    const metin = baslik.textContent?.trim() || `baslik-${index}`;
    const id = slugify(`${metin}-${index}`);
    baslik.id = id;
    toc.push({ id, text: metin, level: baslik.tagName === 'H2' ? 2 : 3 });
  });

  return { html: doc.body.innerHTML, toc };
};
