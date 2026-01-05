import React, { useEffect, useMemo } from 'react';
import { Link, useParams } from 'react-router-dom';
import ShareButtons from '../components/ShareButtons';
import Toc from '../components/Toc';
import PostCard from '../components/PostCard';
import posts from '../data/posts';
import { readingTime } from '../utils/readingTime';
import { format } from '../utils/slug';
import { buildToc } from '../utils/toc';
import { setMetaDescription, setTitle } from '../utils/seo';
import NotFound from './NotFound';

const sanitizeContent = (html: string) => {
  const allowed = ['P', 'BR', 'STRONG', 'EM', 'UL', 'OL', 'LI', 'A', 'H2', 'H3', 'BLOCKQUOTE', 'CODE', 'PRE'];
  const doc = new DOMParser().parseFromString(html, 'text/html');

  const cleanNode = (node: Element | ChildNode): boolean => {
    if (node.nodeType === Node.TEXT_NODE) return true;
    if (node.nodeType !== Node.ELEMENT_NODE) {
      node.parentNode?.removeChild(node);
      return false;
    }

    const el = node as Element;
    if (!allowed.includes(el.tagName)) {
      el.replaceWith(...Array.from(el.childNodes));
      return false;
    }

    if (el.tagName === 'A') {
      const href = el.getAttribute('href') || '';
      const izinli = href.startsWith('http') || href.startsWith('#');
      if (!izinli) {
        el.removeAttribute('href');
      }
      el.setAttribute('rel', 'noreferrer');
    }

    Array.from(el.attributes).forEach((attr) => {
      if (el.tagName === 'A' && attr.name === 'href') return;
      if (['class', 'id'].includes(attr.name)) return;
      if (attr.name.startsWith('aria-')) return;
      el.removeAttribute(attr.name);
    });

    Array.from(el.childNodes).forEach((child) => cleanNode(child));
    return true;
  };

  Array.from(doc.body.childNodes).forEach((child) => cleanNode(child));
  return doc.body.innerHTML;
};

const PostDetail: React.FC = () => {
  const { slug } = useParams();
  const post = posts.find((p) => p.slug === slug);

  useEffect(() => {
    if (!post) return;
    setTitle(`${post.title} | EkipBul Blog`);
    setMetaDescription(post.excerpt);
  }, [post]);

  const { html, toc } = useMemo(() => {
    const temiz = sanitizeContent(post?.content || '');
    return buildToc(temiz);
  }, [post]);

  const ilgili = useMemo(() => {
    if (!post) return [];
    const kategoriUyan = posts.filter((p) => p.category.slug === post.category.slug && p.slug !== post.slug);
    const etiketeGore = posts.filter(
      (p) =>
        p.slug !== post.slug &&
        p.tags.some((tag) => post.tags.some((mevcut) => mevcut.slug === tag.slug)) &&
        !kategoriUyan.includes(p)
    );
    const diger = posts.filter((p) => p.slug !== post.slug && !kategoriUyan.includes(p) && !etiketeGore.includes(p));
    const birlesik = [...kategoriUyan, ...etiketeGore, ...diger];
    return birlesik.slice(0, 6);
  }, [post]);

  if (!post) {
    return <NotFound />;
  }

  const okumaSuresi = readingTime(post.content);
  const guncelUrl = typeof window !== 'undefined' ? window.location.href : '';

  return (
    <div className="kapsayici sayfa detay">
      <article className="yazi">
        <header className="yazi-baslik">
          <p className="etiket">{post.category.name}</p>
          <h1>{post.title}</h1>
          <div className="yazi-meta">
            <span>{format(post.publishedAt)}</span>
            <span aria-label="Yazar">{post.author.name}</span>
            <span>{okumaSuresi}</span>
          </div>
          <div className="etiketler">
            {post.tags.map((tag) => (
              <Link key={tag.slug} to={`/arama?q=${encodeURIComponent(tag.name)}`} className="etiket">
                #{tag.name}
              </Link>
            ))}
          </div>
        </header>

        {post.coverImage && (
          <div className="yazi-gorsel">
            <img src={post.coverImage} alt={post.title} loading="lazy" />
          </div>
        )}

        <div className="yazi-icerik">
          <Toc items={toc} />
          <div className="icerik-govde" dangerouslySetInnerHTML={{ __html: html }} />
        </div>

        <ShareButtons url={guncelUrl} title={post.title} />
      </article>

      <section className="bolum">
        <div className="bolum-baslik">
          <h2>İlgili Yazılar</h2>
        </div>
        <div className="grid">
          {ilgili.map((p) => (
            <PostCard key={p.id} post={p} />
          ))}
        </div>
      </section>
    </div>
  );
};

export default PostDetail;
