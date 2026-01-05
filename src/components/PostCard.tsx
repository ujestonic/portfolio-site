import React from 'react';
import { Link } from 'react-router-dom';
import type { Post } from '../types/Post';
import { readingTime } from '../utils/readingTime';
import { format } from '../utils/slug';

interface Props {
  post: Post;
}

const PostCard: React.FC<Props> = ({ post }) => {
  const okumaSuresi = readingTime(post.content);

  return (
    <article className="kart">
      {post.coverImage && (
        <Link to={`/blog/${post.slug}`} className="kart-gorsel">
          <img src={post.coverImage} alt={post.title} loading="lazy" />
        </Link>
      )}
      <div className="kart-icerik">
        <div className="kart-ust">
          <Link to={`/kategori/${post.category.slug}`} className="kategori-etiket">
            {post.category.name}
          </Link>
          <span className="etiket okuma-suresi">{okumaSuresi}</span>
        </div>
        <h3 className="kart-baslik">
          <Link to={`/blog/${post.slug}`}>{post.title}</Link>
        </h3>
        <p className="kart-ozet">{post.excerpt}</p>
        <div className="kart-alt">
          <span>{post.author.name}</span>
          <span aria-label="Yayın tarihi">{format(post.publishedAt)}</span>
        </div>
      </div>
    </article>
  );
};

export default PostCard;
