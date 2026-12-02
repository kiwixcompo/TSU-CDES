'use client';

import { useEffect } from 'react';
import { getApiContentUrl, useStore } from '@/lib/store';

export default function ContentSync() {
  const setServerContent = useStore((state) => state.setServerContent);

  useEffect(() => {
    let active = true;

    fetch(getApiContentUrl(), { cache: 'no-store' })
      .then((res) => (res.ok ? res.json() : null))
      .then((data) => {
        if (active && data?.ok && data?.exists && data?.content) {
          setServerContent(data.content);
        }
      })
      .catch(() => {
        // Ignore when running without PHP backend
      });

    return () => {
      active = false;
    };
  }, [setServerContent]);

  return null;
}
