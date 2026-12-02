'use client';

import { useEffect } from 'react';
import { usePathname } from 'next/navigation';
import { useStore } from '@/lib/store';

export default function DynamicFavicon() {
  const logoImage = useStore((state) => state.content.logoImage);
  const pathname = usePathname();

  useEffect(() => {
    if (!logoImage) return;

    const updateIcon = (rel: string) => {
      let link = document.querySelector<HTMLLinkElement>(`link[rel="${rel}"]`);
      if (!link) {
        link = document.createElement('link');
        link.rel = rel;
        document.head.appendChild(link);
      }
      link.href = logoImage;
    };

    updateIcon('icon');
    updateIcon('shortcut icon');
    updateIcon('apple-touch-icon');
  }, [logoImage]);

  useEffect(() => {
    if (pathname?.includes('/admin')) {
      document.title = 'Admin | CDES Taraba State University';
    } else if (pathname?.includes('/events')) {
      document.title = 'Events | CDES Taraba State University';
    } else {
      document.title = 'CDES | Taraba State University';
    }
  }, [pathname]);

  return null;
}
