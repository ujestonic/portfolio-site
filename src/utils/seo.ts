export const setTitle = (title: string) => {
  if (typeof document !== 'undefined') {
    document.title = title;
  }
};

export const setMetaDescription = (desc: string) => {
  if (typeof document === 'undefined') return;
  let meta = document.querySelector('meta[name="description"]');
  if (!meta) {
    meta = document.createElement('meta');
    meta.setAttribute('name', 'description');
    document.head.appendChild(meta);
  }
  meta.setAttribute('content', desc);
};
