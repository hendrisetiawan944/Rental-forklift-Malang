<script>
(function () {
    if (window.compressImageInputFile) return;

    window.formatFileSize = function (bytes) {
        if (!bytes || bytes < 1024) return `${bytes || 0} B`;
        if (bytes < 1024 * 1024) return `${Math.round(bytes / 1024)} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(2).replace('.', ',')} MB`;
    };

    function loadImageElement(file) {
        return new Promise((resolve, reject) => {
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => {
                URL.revokeObjectURL(url);
                resolve(img);
            };
            img.onerror = (err) => {
                URL.revokeObjectURL(url);
                reject(err);
            };
            img.src = url;
        });
    }

    function canvasToBlob(canvas, mime, quality) {
        return new Promise((resolve) => {
            canvas.toBlob((blob) => resolve(blob), mime, quality);
        });
    }

    window.compressImageInputFile = async function (file, inputEl, options = {}) {
        const maxWidth = options.maxWidth || 1100;
        const quality = options.quality || 0.78;
        const originalSize = file.size;

        if (!file || !file.type || !file.type.startsWith('image/') || file.type === 'image/svg+xml') {
            return { file, originalSize, compressedSize: originalSize, compressed: false };
        }

        try {
            const img = await loadImageElement(file);
            const srcW = img.naturalWidth || img.width;
            const srcH = img.naturalHeight || img.height;

            if (!srcW || !srcH) {
                return { file, originalSize, compressedSize: originalSize, compressed: false };
            }

            const needsResize = srcW > maxWidth;
            const targetW = needsResize ? maxWidth : srcW;
            const targetH = needsResize ? Math.round((srcH / srcW) * targetW) : srcH;

            // Jika sudah sangat ringan (<= 100 KB), JPEG/WEBP, dan tidak perlu resize, langsung gunakan
            if (!needsResize && originalSize <= 100 * 1024 && (file.type === 'image/jpeg' || file.type === 'image/webp')) {
                return {
                    file,
                    originalSize,
                    compressedSize: originalSize,
                    width: targetW,
                    height: targetH,
                    compressed: false,
                };
            }

            const canvas = document.createElement('canvas');
            canvas.width = targetW;
            canvas.height = targetH;

            const ctx = canvas.getContext('2d');
            if (!ctx) {
                return { file, originalSize, compressedSize: originalSize, compressed: false };
            }

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, targetW, targetH);
            ctx.drawImage(img, 0, 0, targetW, targetH);

            const blob = await canvasToBlob(canvas, 'image/jpeg', quality);
            if (!blob) {
                return { file, originalSize, compressedSize: originalSize, compressed: false };
            }

            // Gunakan hasil kompresi bila lebih kecil atau bila dimensi diperkecil
            if (blob.size < originalSize || needsResize) {
                const baseName = (file.name || 'image').replace(/\.[^/.]+$/, '');
                const compressedFile = new File([blob], `${baseName}.jpg`, {
                    type: 'image/jpeg',
                    lastModified: Date.now(),
                });

                if (inputEl && typeof DataTransfer !== 'undefined') {
                    const dt = new DataTransfer();
                    dt.items.add(compressedFile);
                    inputEl.files = dt.files;
                }

                return {
                    file: compressedFile,
                    originalSize,
                    compressedSize: compressedFile.size,
                    width: targetW,
                    height: targetH,
                    compressed: true,
                };
            }

            return {
                file,
                originalSize,
                compressedSize: originalSize,
                width: targetW,
                height: targetH,
                compressed: false,
            };
        } catch (_) {
            return { file, originalSize, compressedSize: originalSize, compressed: false };
        }
    };
})();
</script>
