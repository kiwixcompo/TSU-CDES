'use client';

import { useState, useRef, useEffect } from 'react';
import { Upload, Link as LinkIcon, CheckCircle2, Loader2, X } from 'lucide-react';
import { convertToCompressedWebP, formatBytes } from '@/lib/image-utils';

interface ImageUploadProps {
  label: string;
  value: string;
  onChange: (val: string) => void;
  placeholder?: string;
  maxDimension?: number;
}

export default function ImageUpload({
  label,
  value,
  onChange,
  placeholder = 'https://...',
  maxDimension = 1400,
}: ImageUploadProps) {
  const [mode, setMode] = useState<'upload' | 'link'>('upload');
  const [error, setError] = useState('');
  const [isProcessing, setIsProcessing] = useState(false);
  const [uploadStats, setUploadStats] = useState<string>('');
  const [toastMessage, setToastMessage] = useState<string>('');
  const fileInputRef = useRef<HTMLInputElement>(null);

  useEffect(() => {
    if (!toastMessage) return;
    const timer = setTimeout(() => setToastMessage(''), 4500);
    return () => clearTimeout(timer);
  }, [toastMessage]);

  const handleFileChange = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
      setError('Please select a valid image file (PNG, JPG, WebP, GIF, etc.).');
      return;
    }

    if (file.size > 20 * 1024 * 1024) {
      setError('File size exceeds 20MB limit.');
      return;
    }

    setError('');
    setIsProcessing(true);

    try {
      const result = await convertToCompressedWebP(file, {
        maxDimension,
        targetMaxBytes: 180 * 1024,
      });

      onChange(result.dataUrl);

      const savedPercent =
        result.originalSize > 0
          ? Math.max(0, Math.round((1 - result.compressedSize / result.originalSize) * 100))
          : 0;

      const stats = `${formatBytes(result.originalSize)} → ${formatBytes(result.compressedSize)} WebP${
        savedPercent > 0 ? ` (-${savedPercent}%)` : ''
      }`;

      setUploadStats(stats);
      setToastMessage(`${label} uploaded & converted to WebP (${stats})`);
    } catch (err: any) {
      setError(err?.message || 'Failed to convert and upload image.');
    } finally {
      setIsProcessing(false);
      if (fileInputRef.current) {
        fileInputRef.current.value = '';
      }
    }
  };

  return (
    <div className="space-y-3">
      {/* Floating Upload Notification Toast */}
      {toastMessage && (
        <div
          role="status"
          className="fixed top-5 right-5 z-[200] max-w-sm bg-emerald-600 text-white px-4 py-3 rounded-xl shadow-xl flex items-center gap-3 border border-emerald-500 animate-in fade-in slide-in-from-top-2"
        >
          <CheckCircle2 size={20} className="flex-shrink-0" />
          <div className="text-sm font-medium flex-1">{toastMessage}</div>
          <button
            type="button"
            onClick={() => setToastMessage('')}
            className="text-emerald-100 hover:text-white"
            aria-label="Dismiss notification"
          >
            <X size={16} />
          </button>
        </div>
      )}

      <div className="flex justify-between items-center mb-2">
        <label className="block text-sm font-medium text-gray-700">{label}</label>
        <div className="flex bg-gray-100 rounded-lg p-1">
          <button
            type="button"
            onClick={() => setMode('upload')}
            className={`px-3 py-1 text-xs font-medium rounded-md transition-colors flex items-center gap-1 ${
              mode === 'upload' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'
            }`}
          >
            <Upload size={12} /> Upload
          </button>
          <button
            type="button"
            onClick={() => setMode('link')}
            className={`px-3 py-1 text-xs font-medium rounded-md transition-colors flex items-center gap-1 ${
              mode === 'link' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'
            }`}
          >
            <LinkIcon size={12} /> Link
          </button>
        </div>
      </div>

      {mode === 'upload' ? (
        <div className="relative space-y-3">
          <input
            type="file"
            accept="image/*"
            ref={fileInputRef}
            onChange={handleFileChange}
            className="hidden"
          />
          <div
            onClick={() => !isProcessing && fileInputRef.current?.click()}
            className={`w-full px-4 py-6 rounded-xl border-2 border-dashed transition-all flex flex-col items-center justify-center gap-2 ${
              isProcessing
                ? 'border-blue-300 bg-blue-50/60 cursor-wait'
                : 'border-gray-300 hover:border-blue-500 hover:bg-blue-50 cursor-pointer'
            }`}
          >
            {isProcessing ? (
              <>
                <Loader2 className="text-blue-600 animate-spin" size={24} />
                <span className="text-sm text-blue-600 font-medium">
                  Converting to WebP & compressing...
                </span>
              </>
            ) : (
              <>
                <Upload className="text-gray-400" size={24} />
                <span className="text-sm text-gray-500 font-medium">
                  Click to upload image (Auto-converted to compressed WebP)
                </span>
              </>
            )}
          </div>

          {uploadStats && (
            <div className="bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-2 rounded-lg text-xs font-medium flex items-center gap-2">
              <CheckCircle2 size={14} className="flex-shrink-0" />
              <span>Image successfully uploaded and compressed ({uploadStats})</span>
            </div>
          )}
        </div>
      ) : (
        <input
          type="text"
          value={value}
          onChange={(e) => {
            setUploadStats('');
            onChange(e.target.value);
          }}
          className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all bg-gray-50 focus:bg-white"
          placeholder={placeholder}
        />
      )}

      {error && <p className="text-red-500 text-xs mt-1">{error}</p>}

      {value && (
        <div className="flex items-center gap-3 p-2 bg-gray-50 border border-gray-200 rounded-xl">
          <img
            src={value}
            alt={label}
            className="w-12 h-12 rounded-lg object-cover border border-gray-200 bg-white flex-shrink-0"
          />
          <div className="min-w-0 flex-1">
            <p className="text-xs font-medium text-gray-700 truncate">
              {value.startsWith('data:image/webp')
                ? '✓ Stored as compressed WebP'
                : value.startsWith('data:image')
                ? '✓ Uploaded image active'
                : '✓ Active image URL'}
            </p>
            <p className="text-[11px] text-gray-400 truncate">
              {value.startsWith('data:') ? 'Saved & ready to display' : value}
            </p>
          </div>
        </div>
      )}
    </div>
  );
}
