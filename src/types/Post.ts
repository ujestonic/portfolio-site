export type Post = {
  id: string;
  title: string;
  slug: string;
  excerpt: string;
  content: string;
  coverImage: string;
  author: { name: string };
  category: { name: string; slug: string };
  tags: { name: string; slug: string }[];
  publishedAt: string;
  featured: boolean;
};
