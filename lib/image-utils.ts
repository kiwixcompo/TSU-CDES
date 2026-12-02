export interface CompressedWebPResult {
  dataUrl: string;
  originalSize: number;
  compressedSize: number;
  width: number;
  height: number;
}

export function formatBytes(bytes: number): string {
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

function estimateBase64Bytes(dataUrl: string): number {
  const base64 = dataUrl.split(',')[1] || '';
  return Math.floor((base64.length * 3) / 4);
}

/**
 * Converts any browser-supported image file to a compressed WebP data URL.
 */
export async function convertToCompressedWebP(
  file: File,
  options: { maxDimension?: number; targetMaxBytes?: number } = {}
): Promise<CompressedWebPResult> {
  const maxDimension = options.maxDimension ?? 1400;
  const targetMaxBytes = options.targetMaxBytes ?? 180 * 1024;

  const objectUrl = URL.createObjectURL(file);

  try {
    const img = await new Promise<HTMLImageElement>((resolve, reject) => {
      const el = new window.Image();
      el.onload = () => resolve(el);
      el.onerror = () => reject(new Error('Could not decode image file.'));
      el.src = objectUrl;
    });

    let width = img.naturalWidth || img.width;
    let height = img.naturalHeight || img.height;

    if (!width || !height) {
      throw new Error('Invalid image dimensions.');
    }

    if (width > maxDimension || height > maxDimension) {
      const ratio = Math.min(maxDimension / width, maxDimension / height);
      width = Math.max(1, Math.round(width * ratio));
      height = Math.max(1, Math.round(height * ratio));
    }

    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;

    const ctx = canvas.getContext('2d');
    if (!ctx) {
      throw new Error('Canvas 2D context unavailable.');
    }

    ctx.drawImage(img, 0, 0, width, height);

    const qualities = [0.82, 0.72, 0.6, 0.48, 0.36];
    let dataUrl = '';

    for (const quality of qualities) {
      dataUrl = canvas.toDataURL('image/webp', quality);
      if (estimateBase64Bytes(dataUrl) <= targetMaxBytes) {
        break;
      }
    }

    if (!dataUrl.startsWith('data:image/webp')) {
      throw new Error('WebP conversion is not supported by this browser.');
    }

    return {
      dataUrl,
      originalSize: file.size,
      compressedSize: estimateBase64Bytes(dataUrl),
      width,
      height,
    };
  } finally {
    URL.revokeObjectURL(objectUrl);
  }
}
