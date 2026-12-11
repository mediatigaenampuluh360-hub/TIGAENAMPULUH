(function registerT360Editor() {
    const factory = (config) => ({
        state: config.state,
        uploadUrl: config.uploadUrl,
        csrfToken: config.csrfToken,
        charCount: 0,
        savedRange: null,
        activePopup: null,
        linkUrl: '',
        linkText: '',
        videoUrl: '',
        uploading: false,
        uploadProgress: 0,
        uploadLabel: '',
        uploadError: '',

        init() {
            this.$nextTick(() => {
                if (this.$refs.editor) {
                    this.$refs.editor.innerHTML = this.state || '';
                    this.decorateMediaBlocks();
                    this.updateCharCount();
                }
            });
            this.$watch('state', (val) => {
                if (this.$refs.editor && document.activeElement !== this.$refs.editor) {
                    const cleanCurrent = this.getCleanHtml();
                    if (cleanCurrent !== (val || '')) {
                        this.$refs.editor.innerHTML = val || '';
                        this.decorateMediaBlocks();
                        this.updateCharCount();
                    }
                }
            });
        },

        decorateMediaBlocks() {
            if (!this.$refs.editor) return;

            // Attach delete buttons to video/iframe containers and figure image containers
            const targets = [];

            this.$refs.editor.querySelectorAll('video, iframe').forEach((mediaEl) => {
                let container = mediaEl.parentElement;
                if (!container || container === this.$refs.editor) {
                    const wrap = document.createElement('div');
                    wrap.style.cssText = 'margin:16px 0;border-radius:10px;overflow:hidden;background:#000;';
                    mediaEl.parentNode.insertBefore(wrap, mediaEl);
                    wrap.appendChild(mediaEl);
                    container = wrap;
                }
                if (!targets.includes(container)) {
                    targets.push({ el: container, kind: 'video' });
                }
            });

            this.$refs.editor.querySelectorAll('figure').forEach((fig) => {
                if (fig.querySelector('img') && !targets.some((t) => t.el === fig)) {
                    targets.push({ el: fig, kind: 'image' });
                }
            });

            targets.forEach(({ el, kind }) => {
                el.classList.add('t360-ne-media-box');
                if (getComputedStyle(el).position === 'static') {
                    el.style.position = 'relative';
                }

                if (!el.querySelector(':scope > .t360-ne-media-del')) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.contentEditable = 'false';
                    btn.className = 't360-ne-media-del';
                    btn.innerHTML = kind === 'video'
                        ? '<span style="font-size:13px;line-height:1;">&times;</span> <span>Hapus Video</span>'
                        : '<span style="font-size:13px;line-height:1;">&times;</span> <span>Hapus Foto</span>';
                    btn.title = kind === 'video' ? 'Hapus video ini dari berita' : 'Hapus foto ini dari berita';
                    btn.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                    });
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        el.remove();
                        this.syncState();
                    });
                    el.appendChild(btn);
                }
            });
        },

        getCleanHtml() {
            if (!this.$refs.editor) return '';
            const clone = this.$refs.editor.cloneNode(true);
            clone.querySelectorAll('.t360-ne-media-del').forEach((btn) => btn.remove());
            clone.querySelectorAll('.t360-ne-media-box').forEach((box) => {
                box.classList.remove('t360-ne-media-box');
                if (box.getAttribute('class') === '') {
                    box.removeAttribute('class');
                }
            });
            return clone.innerHTML;
        },

        escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        },

        saveSelection() {
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0 && this.$refs.editor && this.$refs.editor.contains(sel.anchorNode)) {
                this.savedRange = sel.getRangeAt(0).cloneRange();
            }
        },

        restoreSelection() {
            if (this.$refs.editor) this.$refs.editor.focus();
            if (this.savedRange) {
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(this.savedRange);
            }
        },

        syncState() {
            if (!this.$refs.editor) return;
            this.state = this.getCleanHtml();
            this.updateCharCount();
        },

        updateCharCount() {
            if (!this.$refs.editor) return;
            const clone = this.$refs.editor.cloneNode(true);
            clone.querySelectorAll('.t360-ne-media-del').forEach((btn) => btn.remove());
            const text = (clone.innerText || clone.textContent || '').replace(/\n+$/, '');
            this.charCount = text.length;
        },

        exec(cmd, value = null) {
            this.restoreSelection();
            document.execCommand(cmd, false, value);
            this.decorateMediaBlocks();
            this.syncState();
            this.saveSelection();
        },

        applyFontSize(px) {
            if (!px) return;
            this.restoreSelection();
            const sel = window.getSelection();
            if (sel && !sel.isCollapsed) {
                document.execCommand('fontSize', false, '7');
                this.$refs.editor.querySelectorAll('font[size="7"]').forEach((el) => {
                    const span = document.createElement('span');
                    span.style.fontSize = px + 'px';
                    span.innerHTML = el.innerHTML;
                    el.replaceWith(span);
                });
            } else if (sel && sel.rangeCount > 0) {
                const span = document.createElement('span');
                span.style.fontSize = px + 'px';
                span.innerHTML = '&#8203;';
                const range = sel.getRangeAt(0);
                range.insertNode(span);
                range.setStart(span.firstChild, 1);
                range.collapse(true);
                sel.removeAllRanges();
                sel.addRange(range);
            }
            this.syncState();
            this.saveSelection();
        },

        insertHtmlAtCursor(html) {
            this.restoreSelection();
            document.execCommand('insertHTML', false, html);
            this.decorateMediaBlocks();
            this.syncState();
            this.saveSelection();
        },

        togglePopup(name) {
            this.saveSelection();
            this.uploadError = '';
            this.activePopup = this.activePopup === name ? null : name;
        },

        submitLink() {
            const url = this.linkUrl.trim();
            if (!url) return;
            const label = this.linkText.trim() || url;
            this.insertHtmlAtCursor(
                '<a href="' + this.escapeHtml(url) + '" target="_blank" rel="noopener">' + this.escapeHtml(label) + '</a>&nbsp;'
            );
            this.linkUrl = '';
            this.linkText = '';
            this.activePopup = null;
        },

        submitVideoUrl() {
            const url = this.videoUrl.trim();
            if (!url) return;
            const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
            let html = '';
            if (ytMatch) {
                html = '<div style="margin:16px 0;position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:10px;background:#000;"><iframe src="https://www.youtube.com/embed/' + ytMatch[1] + '" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allowfullscreen></iframe></div><p><br></p>';
            } else {
                html = '<div style="margin:16px 0;border-radius:10px;overflow:hidden;background:#000;"><video controls preload="metadata" style="width:100%;max-height:420px;display:block;"><source src="' + this.escapeHtml(url) + '"></video></div><p><br></p>';
            }
            this.insertHtmlAtCursor(html);
            this.videoUrl = '';
            this.activePopup = null;
        },

        uploadMedia(event, type) {
            const file = event.target.files?.[0];
            if (!file) return;
            event.target.value = '';
            this.uploading = true;
            this.uploadProgress = 0;
            this.uploadError = '';
            this.uploadLabel = (type === 'video' ? 'Mengunggah video: ' : (type === 'image' ? 'Mengunggah foto: ' : 'Mengunggah berkas: ')) + file.name;

            const formData = new FormData();
            formData.append('file', file);
            formData.append('type', type);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', this.uploadUrl, true);
            xhr.setRequestHeader('X-CSRF-TOKEN', this.csrfToken);
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.onprogress = (e) => {
                if (e.lengthComputable) {
                    this.uploadProgress = Math.round((e.loaded / e.total) * 100);
                }
            };

            xhr.onload = () => {
                this.uploading = false;
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const res = JSON.parse(xhr.responseText);
                        if (res.ok && res.url) {
                            const safeUrl = this.escapeHtml(res.url);
                            const safeName = this.escapeHtml(res.name || 'Media Berita');
                            const isImage = res.type === 'image'
                                || type === 'image'
                                || (file.type && file.type.startsWith('image/'))
                                || /\.(jpe?g|png|gif|webp|avif|bmp)(\?.*)?$/i.test(res.url);
                            const isVideo = res.type === 'video'
                                || type === 'video'
                                || (file.type && file.type.startsWith('video/'))
                                || /\.(mp4|webm|ogg|mov)(\?.*)?$/i.test(res.url);

                            if (isImage) {
                                this.insertHtmlAtCursor('<figure style="margin:14px 0;"><img src="' + safeUrl + '" alt="' + safeName + '" style="max-width:100%;height:auto;border-radius:10px;display:block;" /></figure><p><br></p>');
                            } else if (isVideo) {
                                this.insertHtmlAtCursor('<div style="margin:16px 0;border-radius:10px;overflow:hidden;background:#000;"><video controls preload="metadata" style="width:100%;max-height:420px;display:block;"><source src="' + safeUrl + '" type="video/mp4"></video></div><p><br></p>');
                            } else {
                                this.insertHtmlAtCursor('<p><a href="' + safeUrl + '" target="_blank" style="color:#C41E22;font-weight:600;text-decoration:underline;">Lampiran: ' + safeName + '</a></p>');
                            }
                            this.activePopup = null;
                        }
                    } catch (err) {
                        this.uploadError = 'Gagal membaca respons server.';
                    }
                } else {
                    this.uploadError = 'Gagal mengunggah berkas (HTTP ' + xhr.status + ').';
                }
            };

            xhr.onerror = () => {
                this.uploading = false;
                this.uploadError = 'Koneksi terputus saat mengunggah.';
            };

            xhr.send(formData);
        }
    });

    if (window.Alpine) {
        window.Alpine.data('t360NewsEditor', factory);
    } else {
        document.addEventListener('alpine:init', () => {
            window.Alpine.data('t360NewsEditor', factory);
        });
    }
})();
