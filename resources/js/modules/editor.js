// Editor artikel ringan (tanpa dependensi). Tanpa JavaScript, textarea HTML tetap
// dapat dipakai. Keluaran selalu disanitasi ulang di server (ArticleContentSanitizer).

const BLOCKS = { h2: 'H2', p: 'P', blockquote: 'BLOCKQUOTE' };

export function initEditor() {
    document.querySelectorAll('[data-editor]').forEach((root) => {
        const textarea = root.querySelector('textarea');
        const area = root.querySelector('[data-editor-area]');
        const words = root.querySelector('[data-editor-words]') || root.parentElement?.querySelector('[data-editor-words]');
        if (!textarea || !area) return;

        area.innerHTML = textarea.value;
        textarea.hidden = true;
        root.querySelector('[data-editor-ui]').hidden = false;

        const sync = () => {
            textarea.value = area.innerHTML.trim() === '<br>' ? '' : area.innerHTML;
            if (words) {
                const count = (area.innerText.trim().match(/\S+/g) || []).length;
                words.textContent = `${count} kata · sekitar ${Math.max(1, Math.ceil(count / 200))} menit membaca`;
            }
        };

        root.querySelectorAll('[data-cmd]').forEach((button) => {
            button.addEventListener('mousedown', (e) => e.preventDefault());
            button.addEventListener('click', () => {
                area.focus();
                const cmd = button.dataset.cmd;
                if (BLOCKS[cmd]) {
                    document.execCommand('formatBlock', false, BLOCKS[cmd]);
                } else if (cmd === 'link') {
                    const url = window.prompt('Alamat tautan (https://…)');
                    if (url && /^(https?:|mailto:)/i.test(url.trim())) document.execCommand('createLink', false, url.trim());
                } else {
                    document.execCommand(cmd, false);
                }
                sync();
            });
        });

        area.addEventListener('input', sync);
        area.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = e.clipboardData?.getData('text/plain') || '';
            document.execCommand('insertText', false, text);
        });
        textarea.form?.addEventListener('submit', sync);
        document.execCommand('defaultParagraphSeparator', false, 'p');
        sync();
    });
}
