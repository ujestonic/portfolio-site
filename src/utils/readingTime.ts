const KELIME_HIZI = 200;

const temizle = (icerik: string) => icerik.replace(/<[^>]*>/g, ' ');

export const readingTime = (icerik: string): string => {
  const metin = temizle(icerik);
  const kelimeler = metin.trim().split(/\s+/).filter(Boolean);
  const dakika = Math.max(1, Math.ceil(kelimeler.length / KELIME_HIZI));
  return `${dakika} dk okuma`;
};
