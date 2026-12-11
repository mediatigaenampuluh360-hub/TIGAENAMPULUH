<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    @php
        $statePath = $getStatePath();
        $editorId = 'news-editor-' . str_replace(['.', '[', ']'], '-', $statePath);
    @endphp

    <div
        x-data="t360NewsEditor({
            state: $wire.$entangle('{{ $statePath }}'),
            uploadUrl: '{{ route('admin.editor.upload') }}',
            csrfToken: '{{ csrf_token() }}'
        })"
        class="t360-ne-wrapper"
        @click.outside="activePopup = null"
    >
        <!-- Hidden File Inputs -->
        <input type="file" x-ref="imageInput" accept="image/*" style="display:none" @change="uploadMedia($event, 'image')" />
        <input type="file" x-ref="videoInput" accept="video/*" style="display:none" @change="uploadMedia($event, 'video')" />
        <input type="file" x-ref="attachInput" style="display:none" @change="uploadMedia($event, 'attachment')" />

        <!-- Toolbar matching Reference Image -->
        <div class="t360-ne-toolbar">
            <!-- Bold, Italic, Underline -->
            <button type="button" class="t360-ne-btn" title="Tebal (Bold)" @mousedown.prevent="exec('bold')"><strong>B</strong></button>
            <button type="button" class="t360-ne-btn" title="Miring (Italic)" @mousedown.prevent="exec('italic')"><em>I</em></button>
            <button type="button" class="t360-ne-btn" title="Garis Bawah (Underline)" @mousedown.prevent="exec('underline')"><span style="text-decoration:underline;">U</span></button>

            <!-- Paragraph / Heading Dropdown -->
            <select class="t360-ne-select" title="Format Paragraf" @focus="saveSelection()" @change="exec('formatBlock', $event.target.value); $event.target.selectedIndex = 0;">
                <option value="" disabled selected>¶</option>
                <option value="P">Paragraf</option>
                <option value="H2">Judul Besar (H2)</option>
                <option value="H3">Subjudul (H3)</option>
                <option value="BLOCKQUOTE">Kutipan</option>
            </select>

            <span class="t360-ne-sep"></span>

            <!-- Font Family (Default) -->
            <select class="t360-ne-select t360-ne-select-font" title="Jenis Huruf" @focus="saveSelection()" @change="exec('fontName', $event.target.value)">
                <option value="Plus Jakarta Sans, sans-serif">Default</option>
                <option value="Arial, sans-serif">Arial</option>
                <option value="Georgia, serif">Georgia</option>
                <option value="'Times New Roman', serif">Times New Roman</option>
                <option value="Verdana, sans-serif">Verdana</option>
                <option value="'Courier New', monospace">Courier New</option>
            </select>

            <!-- Text Color -->
            <div class="t360-ne-rel">
                <button type="button" class="t360-ne-btn" title="Warna Teks" @mousedown.prevent="togglePopup('color')">
                    <span style="font-weight:700;border-bottom:2px solid #C41E22;line-height:1;">A</span>
                    <span style="font-size:9px;margin-left:2px;">▾</span>
                </button>
                <div x-show="activePopup === 'color'" x-cloak class="t360-ne-popover t360-ne-colors">
                    @foreach(['#111111', '#C41E22', '#1D4ED8', '#15803D', '#B45309', '#6B7280', '#7C3AED', '#FFFFFF'] as $c)
                        <button type="button" class="t360-ne-swatch" style="background:{{ $c }};" @mousedown.prevent="exec('foreColor', '{{ $c }}'); activePopup = null;"></button>
                    @endforeach
                </div>
            </div>

            <!-- Highlight Color -->
            <div class="t360-ne-rel">
                <button type="button" class="t360-ne-btn" title="Warna Sorotan (Highlight)" @mousedown.prevent="togglePopup('hilite')">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487z"/></svg>
                    <span style="font-size:9px;margin-left:1px;">▾</span>
                </button>
                <div x-show="activePopup === 'hilite'" x-cloak class="t360-ne-popover t360-ne-colors">
                    @foreach(['transparent', '#FEF08A', '#FECACA', '#BBF7D0', '#BFDBFE', '#E9D5FF', '#FED7AA'] as $bg)
                        <button type="button" class="t360-ne-swatch" style="background:{{ $bg === 'transparent' ? '#ffffff' : $bg }};" title="{{ $bg === 'transparent' ? 'Hapus sorotan' : $bg }}" @mousedown.prevent="exec('hiliteColor', '{{ $bg }}'); activePopup = null;">{{ $bg === 'transparent' ? '×' : '' }}</button>
                    @endforeach
                </div>
            </div>

            <!-- Font Size (14) -->
            <select class="t360-ne-select" title="Ukuran Huruf" @focus="saveSelection()" @change="applyFontSize($event.target.value)">
                <option value="12">12</option>
                <option value="14" selected>14</option>
                <option value="16">16</option>
                <option value="18">18</option>
                <option value="20">20</option>
                <option value="24">24</option>
                <option value="28">28</option>
            </select>

            <span class="t360-ne-sep"></span>

            <!-- Bullet & Numbered Lists -->
            <button type="button" class="t360-ne-btn" title="Daftar Poin" @mousedown.prevent="exec('insertUnorderedList')">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm0 5.25h.007v.008H3.75V12zm0 5.25h.007v.008H3.75v-.008z"/></svg>
            </button>
            <button type="button" class="t360-ne-btn" title="Daftar Bernomor" @mousedown.prevent="exec('insertOrderedList')">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 7.5v-2.25L3 6m.75 6.75H3l1.5-1.5a.75.75 0 00-1.06-1.06L3 10.625m0 6.875h1.5"/></svg>
            </button>

            <span class="t360-ne-sep"></span>

            <!-- Link -->
            <div class="t360-ne-rel">
                <button type="button" class="t360-ne-btn" title="Sisipkan Tautan" @mousedown.prevent="togglePopup('link')">
                    <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m9.86-2.556a4.5 4.5 0 00-1.242-7.244l-4.5-4.5a4.5 4.5 0 00-6.364 6.364L4.34 8.374"/></svg>
                </button>
                <div x-show="activePopup === 'link'" x-cloak class="t360-ne-popover t360-ne-formpop">
                    <div class="t360-ne-poptitle">Sisipkan Tautan</div>
                    <input type="url" x-model="linkUrl" placeholder="https://..." class="t360-ne-input" @keydown.enter.prevent="submitLink()" />
                    <input type="text" x-model="linkText" placeholder="Teks tautan (opsional)" class="t360-ne-input" @keydown.enter.prevent="submitLink()" />
                    <div style="display:flex;gap:6px;margin-top:6px;">
                        <button type="button" class="t360-ne-primary" @click="submitLink()">Buat Tautan</button>
                        <button type="button" class="t360-ne-secondary" @click="activePopup = null">Batal</button>
                    </div>
                </div>
            </div>

            <!-- Insert Photo -->
            <button type="button" class="t360-ne-btn" title="Sisipkan Foto ke Isi Berita" @mousedown.prevent="saveSelection(); $refs.imageInput.click()">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/></svg>
            </button>

            <!-- Insert Video (Upload MP4 or Paste YouTube/MP4 URL) -->
            <div class="t360-ne-rel">
                <button type="button" class="t360-ne-btn" title="Sisipkan Video (Upload MP4 / YouTube)" @mousedown.prevent="togglePopup('video')">
                    <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                </button>
                <div x-show="activePopup === 'video'" x-cloak class="t360-ne-popover t360-ne-formpop">
                    <div class="t360-ne-poptitle">Sisipkan Video ke Isi Berita</div>
                    <button type="button" class="t360-ne-upload-btn" @click="$refs.videoInput.click()">
                        Upload Video dari Komputer (MP4/WebM, maks. 1GB)
                    </button>
                    <div style="font-size:11px;color:#6b7280;text-align:center;margin:8px 0 4px;">— atau tempel link YouTube / MP4 —</div>
                    <input type="url" x-model="videoUrl" placeholder="https://www.youtube.com/watch?v=..." class="t360-ne-input" @keydown.enter.prevent="submitVideoUrl()" />
                    <div style="display:flex;gap:6px;margin-top:6px;">
                        <button type="button" class="t360-ne-primary" @click="submitVideoUrl()">Sisipkan Video</button>
                        <button type="button" class="t360-ne-secondary" @click="activePopup = null">Batal</button>
                    </div>
                </div>
            </div>

            <!-- Attach File -->
            <button type="button" class="t360-ne-btn" title="Lampirkan Berkas" @mousedown.prevent="saveSelection(); $refs.attachInput.click()">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/></svg>
            </button>

            <!-- Alignment Dropdown -->
            <div class="t360-ne-rel">
                <button type="button" class="t360-ne-btn" title="Perataan Teks" @mousedown.prevent="togglePopup('align')">
                    <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h12m-12 5.25h16.5"/></svg>
                    <span style="font-size:9px;margin-left:1px;">▾</span>
                </button>
                <div x-show="activePopup === 'align'" x-cloak class="t360-ne-popover" style="min-width:130px;padding:4px;">
                    <button type="button" class="t360-ne-menu-item" @mousedown.prevent="exec('justifyLeft'); activePopup = null;">Rata Kiri</button>
                    <button type="button" class="t360-ne-menu-item" @mousedown.prevent="exec('justifyCenter'); activePopup = null;">Rata Tengah</button>
                    <button type="button" class="t360-ne-menu-item" @mousedown.prevent="exec('justifyRight'); activePopup = null;">Rata Kanan</button>
                    <button type="button" class="t360-ne-menu-item" @mousedown.prevent="exec('justifyFull'); activePopup = null;">Rata Kiri-Kanan</button>
                </div>
            </div>

            <span class="t360-ne-sep"></span>

            <!-- Undo / Redo -->
            <button type="button" class="t360-ne-btn" title="Urungkan (Undo)" @mousedown.prevent="exec('undo')">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
            </button>
            <button type="button" class="t360-ne-btn" title="Ulangi (Redo)" @mousedown.prevent="exec('redo')">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l6-6m0 0l-6-6m6 6H9a6 6 0 000 12h3"/></svg>
            </button>
        </div>

        <!-- Upload Progress Indicator -->
        <div x-show="uploading" x-cloak style="padding:8px 14px;background:#FEF2F2;border-bottom:1px solid #FECACA;font-size:12px;color:#991B1B;">
            <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                <span x-text="uploadLabel"></span>
                <strong x-text="uploadProgress + '%'"></strong>
            </div>
            <div style="height:6px;background:#FEE2E2;border-radius:9999px;overflow:hidden;">
                <div :style="'width:' + uploadProgress + '%;height:100%;background:#C41E22;transition:width 0.15s;'"></div>
            </div>
        </div>
        <div x-show="uploadError" x-cloak x-text="uploadError" style="padding:8px 14px;background:#FEF2F2;border-bottom:1px solid #FECACA;font-size:12px;color:#DC2626;font-weight:600;"></div>

        <!-- Editable Content Area -->
        <div
            id="{{ $editorId }}"
            x-ref="editor"
            wire:ignore
            contenteditable="true"
            class="t360-ne-body"
            @input="syncState()"
            @keyup="saveSelection()"
            @mouseup="saveSelection()"
            @blur="syncState()"
        ></div>

        <!-- Footer: Character Counter matching Reference ("0 characters") -->
        <div class="t360-ne-footer">
            <span x-text="charCount + ' characters'">0 characters</span>
        </div>
    </div>
</x-dynamic-component>
