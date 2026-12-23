const isPreviewableImage = (file) => file.type.startsWith('image/')
    || /\.(jpe?g|png|webp)$/i.test(file.name);

export function startImageUploadPreviews() {
    document.querySelectorAll('input[type="file"][accept*="image/"]').forEach((input) => {
        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const previewContainer = document.createElement('div');
        const previewUrls = new Set();

        previewContainer.className = 'mt-3 flex flex-wrap gap-3';
        previewContainer.setAttribute('aria-label', 'Selected image previews');
        previewContainer.setAttribute('aria-live', 'polite');

        const clearPreviews = () => {
            previewUrls.forEach((url) => URL.revokeObjectURL(url));
            previewUrls.clear();
            previewContainer.replaceChildren();
        };

        input.addEventListener('change', () => {
            clearPreviews();

            const files = [...(input.files ?? [])].filter(isPreviewableImage);

            if (files.length === 0) {
                previewContainer.remove();

                return;
            }

            input.insertAdjacentElement('afterend', previewContainer);

            const heading = document.createElement('p');

            heading.className = 'w-full text-xs font-semibold text-slate-700';
            heading.textContent = files.length === 1 ? 'Selected image preview' : 'Selected image previews';
            previewContainer.append(heading);

            files.forEach((file) => {
                const imageUrl = URL.createObjectURL(file);
                const figure = document.createElement('figure');
                const image = document.createElement('img');
                const caption = document.createElement('figcaption');

                previewUrls.add(imageUrl);
                figure.className = 'space-y-1';
                image.src = imageUrl;
                image.alt = `Preview of ${file.name}`;
                image.className = 'h-24 w-32 rounded-lg border border-slate-200 bg-slate-50 object-contain';
                caption.className = 'max-w-32 break-all text-[11px] text-slate-600';
                caption.textContent = file.name;
                figure.append(image, caption);
                previewContainer.append(figure);
            });
        });
    });
}
