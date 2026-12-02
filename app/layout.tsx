import type {Metadata} from 'next';
import Script from 'next/script';
import DynamicFavicon from '@/components/DynamicFavicon';
import ContentSync from '@/components/ContentSync';
import './globals.css'; // Global styles

export const metadata: Metadata = {
  title: 'CDES | Taraba State University',
  description: 'Directorate of Career Development and Employability Services, Taraba State University',
};

export default function RootLayout({children}: {children: React.ReactNode}) {
  return (
    <html lang="en" className="scroll-smooth">
      <body suppressHydrationWarning className="antialiased">
        <ContentSync />
        <DynamicFavicon />
        {children}
        <Script src="https://js.puter.com/v2/" strategy="afterInteractive" crossOrigin="anonymous" />
      </body>
    </html>
  );
}
