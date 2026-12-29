/* IoT Hub AI Assistant — vanilla JS, tanpa dependensi.
 * Semua teks dari AI di-escape sebelum dirender; kartu produk dibuat lewat DOM (textContent). */
(function (root, factory) {
    var api = factory();
    if (typeof module === 'object' && module.exports) {
        module.exports = api; // dipakai untuk pengujian di Node
    } else {
        root.AiChatMarkdown = api;
        if (typeof document !== 'undefined') {
            var start = function () { api.boot(); };
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
            else start();
        }
    }
})(typeof window !== 'undefined' ? window : this, function () {
    'use strict';

    /* ================================================================
     *  Markdown (aman): escape dulu, baru ubah sintaks menjadi HTML.
     * ================================================================ */
    function escapeHtml(s) {
        return String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function inline(text) {
        var codes = [];
        text = String(text).replace(/\u0000/g, '');
        text = text.replace(/`([^`\n]+)`/g, function (m, c) {
            codes.push(c);
            return '\u0000' + (codes.length - 1) + '\u0000';
        });
        text = escapeHtml(text);
        text = text.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, function (m, label, url) {
            return '<a href="' + url + '" target="_blank" rel="noopener noreferrer">' + label + '</a>';
        });
        text = text.replace(/\*\*([^*\n]+?)\*\*/g, '<strong>$1</strong>');
        text = text.replace(/(^|[^*\w])\*([^*\s][^*\n]*?)\*(?!\*)/g, '$1<em>$2</em>');
        text = text.replace(/\u0000(\d+)\u0000/g, function (m, i) {
            return '<code>' + escapeHtml(codes[+i]) + '</code>';
        });
        return text;
    }

    function splitRow(line) {
        var t = line.trim();
        if (t.charAt(0) === '|') t = t.slice(1);
        if (t.charAt(t.length - 1) === '|') t = t.slice(0, -1);
        return t.split('|').map(function (c) { return c.trim(); });
    }

    var RE = {
        fence: /^\s*```\s*([\w+#.-]*)\s*$/,
        heading: /^(#{1,4})\s+(.*)$/,
        hr: /^\s*(?:-{3,}|\*{3,}|_{3,})\s*$/,
        quote: /^\s*>\s?(.*)$/,
        list: /^(\s*)([-*+]|\d+[.)])\s+(.*)$/,
        tableSep: /^\s*\|?\s*:?-{2,}:?\s*(\|\s*:?-{2,}:?\s*)*\|?\s*$/
    };

    function isBlockStart(line, next) {
        return RE.fence.test(line) || RE.heading.test(line) || RE.hr.test(line) ||
            RE.quote.test(line) || RE.list.test(line) ||
            (line.indexOf('|') !== -1 && next !== undefined && RE.tableSep.test(next));
    }

    function renderList(items) {
        var html = '', stack = [];
        items.forEach(function (it) {
            var tag = it.ordered ? 'ol' : 'ul';
            while (stack.length && it.indent < stack[stack.length - 1].indent) {
                html += '</li></' + stack.pop().tag + '>';
            }
            if (!stack.length || it.indent > stack[stack.length - 1].indent) {
                html += '<' + tag + '><li>' + inline(it.text);
                stack.push({ indent: it.indent, tag: tag });
            } else {
                html += '</li><li>' + inline(it.text);
            }
        });
        while (stack.length) html += '</li></' + stack.pop().tag + '>';
        return html;
    }

    function markdownToHtml(src) {
        var lines = String(src || '').replace(/\r\n?/g, '\n').split('\n');
        var out = [], i = 0;

        while (i < lines.length) {
            var line = lines[i], m;

            if (/^\s*$/.test(line)) { i++; continue; }

            if ((m = RE.fence.exec(line))) {
                var lang = m[1] || '', code = [];
                i++;
                while (i < lines.length && !/^\s*```\s*$/.test(lines[i])) { code.push(lines[i]); i++; }
                i++; // lewati penutup
                out.push('<div class="ai-code"><div class="ai-code-bar"><span>' + escapeHtml(lang || 'kode') +
                    '</span><button type="button" class="ai-copy">Salin</button></div><pre><code>' +
                    escapeHtml(code.join('\n')) + '</code></pre></div>');
                continue;
            }

            if ((m = RE.heading.exec(line))) {
                var level = Math.min(m[1].length + 2, 6);
                out.push('<h' + level + '>' + inline(m[2]) + '</h' + level + '>');
                i++; continue;
            }

            if (RE.hr.test(line)) { out.push('<hr>'); i++; continue; }

            if (line.indexOf('|') !== -1 && i + 1 < lines.length && RE.tableSep.test(lines[i + 1])) {
                var head = splitRow(line), rows = [];
                i += 2;
                while (i < lines.length && lines[i].indexOf('|') !== -1 && !/^\s*$/.test(lines[i])) {
                    rows.push(splitRow(lines[i])); i++;
                }
                var t = '<div class="ai-table-wrap"><table><thead><tr>' +
                    head.map(function (c) { return '<th>' + inline(c) + '</th>'; }).join('') +
                    '</tr></thead><tbody>' +
                    rows.map(function (r) {
                        return '<tr>' + head.map(function (_, ci) { return '<td>' + inline(r[ci] || '') + '</td>'; }).join('') + '</tr>';
                    }).join('') + '</tbody></table></div>';
                out.push(t);
                continue;
            }

            if (RE.quote.test(line)) {
                var q = [];
                while (i < lines.length && RE.quote.test(lines[i])) { q.push(RE.quote.exec(lines[i])[1]); i++; }
                out.push('<blockquote>' + q.map(inline).join('<br>') + '</blockquote>');
                continue;
            }

            if (RE.list.test(line)) {
                var items = [];
                while (i < lines.length && RE.list.test(lines[i])) {
                    var lm = RE.list.exec(lines[i]);
                    items.push({ indent: lm[1].replace(/\t/g, '    ').length, ordered: /\d/.test(lm[2]), text: lm[3] });
                    i++;
                }
                out.push(renderList(items));
                continue;
            }

            var para = [];
            while (i < lines.length && !/^\s*$/.test(lines[i]) && (para.length === 0 || !isBlockStart(lines[i], lines[i + 1]))) {
                para.push(lines[i]); i++;
            }
            out.push('<p>' + para.map(inline).join('<br>') + '</p>');
        }

        return out.join('');
    }

    /* ================================================================
     *  Aplikasi chat
     * ================================================================ */
    function boot() {
        var app = document.getElementById('aiApp');
        if (!app) return;

        var $ = function (id) { return document.getElementById(id); };
        var el = {
            history: $('aiHistory'), messages: $('aiMessages'), form: $('aiForm'), input: $('aiInput'),
            send: $('aiSend'), status: $('aiStatus'), statusText: $('aiStatusText'), title: $('aiConvTitle'),
            newBtn: $('aiNew'), toggle: $('aiToggle'), backdrop: $('aiBackdrop')
        };
        var cfg = {
            loggedIn: app.dataset.loggedIn === '1',
            base: (app.dataset.base || '/asisten-ai').replace(/\/$/, ''),
            loginUrl: app.dataset.loginUrl || '/login',
            geminiKeys: parseInt(app.dataset.geminiKeys || '0', 10),
            geminiModel: app.dataset.geminiModel,
            groq: app.dataset.groq === '1',
            groqModel: app.dataset.groqModel
        };
        var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

        var state = { conversations: [], activeId: null, guestHistory: [], sending: false };

        var MODEL_LABELS = {
            'gemini-2.5-flash': 'Gemini 2.5 Flash',
            'llama-3.3-70b-versatile': 'Groq · Llama 3.3 70B'
        };
        function modelLabel(name) { return MODEL_LABELS[name] || name || 'AI'; }

        var ICONS = {
            pin: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 17v5M9 3h6l-1 6 3 3v2H7v-2l3-3-1-6z"/></svg>',
            trash: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>'
        };

        /* ---------- status model ---------- */
        function setStatus(stateName, text) {
            el.status.dataset.state = stateName;
            el.statusText.textContent = text;
        }
        function idleStatus() {
            if (cfg.geminiKeys > 0) {
                setStatus('ok', modelLabel(cfg.geminiModel) + (cfg.geminiKeys > 1 ? ' · ' + cfg.geminiKeys + ' key' : '') + (cfg.groq ? ' + cadangan' : ''));
            } else if (cfg.groq) {
                setStatus('fallback', modelLabel(cfg.groqModel) + ' (cadangan)');
            } else {
                setStatus('error', 'AI belum dikonfigurasi');
            }
        }

        /* ---------- HTTP ---------- */
        function request(method, url, body) {
            var headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf };
            var opts = { method: method, headers: headers, credentials: 'same-origin' };
            if (body !== undefined) { headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
            return fetch(url, opts).then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (data) {
                    if (!res.ok) {
                        var msg = data.error || data.message || 'Terjadi kesalahan (' + res.status + ').';
                        if (data.errors) {
                            var first = Object.keys(data.errors)[0];
                            if (first) msg = data.errors[first][0];
                        }
                        if (res.status === 419) msg = 'Sesi halaman sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.';
                        if (res.status === 429) msg = 'Terlalu banyak pesan dalam waktu singkat. Tunggu sebentar lalu coba lagi.';
                        var err = new Error(msg); err.status = res.status; throw err;
                    }
                    return data;
                });
            });
        }

        /* ---------- render pesan ---------- */
        function scrollDown() { el.messages.scrollTop = el.messages.scrollHeight; }

        function makeEl(tag, cls, text) {
            var n = document.createElement(tag);
            if (cls) n.className = cls;
            if (text !== undefined) n.textContent = text;
            return n;
        }

        function buildCard(item) {
            var card = makeEl('article', 'ai-card is-' + item.type);
            card.appendChild(makeEl('span', 'ai-card-type', item.type === 'project' ? 'Proyek' : item.type === 'kit' ? 'Paket kit' : 'Komponen'));
            card.appendChild(makeEl('h4', '', item.name));
            if (item.subtitle) card.appendChild(makeEl('p', 'ai-card-sub', item.subtitle));

            if (item.type === 'project') {
                var detail = makeEl('a', 'portal-btn', 'Lihat Proyek');
                detail.href = item.detail_url;
                card.appendChild(detail);
                return card;
            }

            var row = makeEl('div', 'ai-card-row');
            row.appendChild(makeEl('strong', '', item.price_label));
            var badge = makeEl('span', 'stock-badge' + (item.stock_state === 'low' ? ' low' : item.stock_state === 'empty' ? ' empty' : ''), item.stock_label);
            row.appendChild(badge);
            card.appendChild(row);

            if (item.available) {
                var a = makeEl('a', 'portal-btn ai-buy', item.button_label);
                a.href = item.checkout_url;
                card.appendChild(a);
            } else {
                card.appendChild(makeEl('span', 'ai-buy-off', 'Stok habis'));
            }
            return card;
        }

        function buildCards(items) {
            var wrap = makeEl('div');
            var grid = makeEl('div', 'ai-cards');
            items.forEach(function (it) { grid.appendChild(buildCard(it)); });
            wrap.appendChild(grid);
            if (!cfg.loggedIn) {
                var note = makeEl('p', 'ai-cards-note');
                note.appendChild(document.createTextNode('Untuk membuka detail atau melanjutkan pembelian, '));
                var a = makeEl('a', '', 'masuk dulu ke akunmu');
                a.href = cfg.loginUrl;
                note.appendChild(a);
                note.appendChild(document.createTextNode('.'));
                wrap.appendChild(note);
            }
            return wrap;
        }

        function buildMessage(msg) {
            var isUser = msg.role === 'user';
            var row = makeEl('div', 'ai-msg ' + (isUser ? 'is-user' : 'is-model') + (msg.isError ? ' is-error' : ''));
            if (!isUser) row.appendChild(makeEl('div', 'ai-avatar', 'AI'));

            var wrap = makeEl('div', 'ai-bubble-wrap');
            var bubble = makeEl('div', 'ai-bubble');

            if (isUser || msg.isError) {
                bubble.textContent = msg.content;
            } else {
                bubble.classList.add('ai-md');
                bubble.innerHTML = markdownToHtml(msg.content);
            }
            wrap.appendChild(bubble);

            if (msg.isError && msg.retryText) {
                var actions = makeEl('div', 'ai-error-actions');
                var retry = makeEl('button', 'ai-retry', 'Coba lagi');
                retry.type = 'button';
                retry.addEventListener('click', function () {
                    row.remove();
                    doSend(msg.retryText, true);
                });
                actions.appendChild(retry);
                bubble.appendChild(actions);
            }

            if (!isUser && !msg.isError && msg.recommended_items && msg.recommended_items.length) {
                wrap.appendChild(buildCards(msg.recommended_items));
            }
            if (!isUser && !msg.isError && msg.model_used) {
                var meta = 'Dijawab oleh ' + modelLabel(msg.model_used);
                if (msg.tokens_used) meta += ' · ' + Number(msg.tokens_used).toLocaleString('id-ID') + ' token';
                wrap.appendChild(makeEl('div', 'ai-meta', meta));
            }

            row.appendChild(wrap);
            return row;
        }

        function renderEmpty() {
            el.messages.textContent = '';
            var box = makeEl('div', 'ai-empty');
            var name = app.dataset.userName;
            box.appendChild(makeEl('h2', '', name ? 'Halo ' + name + ', mau bikin proyek apa?' : 'Mau bikin proyek IoT apa hari ini?'));
            box.appendChild(makeEl('p', '', 'Tanyakan wiring, kode Arduino/ESP32, atau pilihan hardware. Kalau ada kit atau komponen di katalog yang cocok, saya tampilkan langsung dengan harga, stok, dan tombol beli.'));
            var chips = makeEl('div', 'ai-chips');
            [
                'Rekomendasikan kit untuk proyek smart garden dengan ESP32',
                'Bagaimana wiring sensor DHT22 ke ESP32? Sertakan kode contohnya',
                'Komponen apa yang tersedia untuk monitoring suhu dan kelembapan?',
                'Apa beda ESP32 dan Arduino Uno untuk proyek IoT?'
            ].forEach(function (text) {
                var b = makeEl('button', 'ai-chip', text);
                b.type = 'button';
                b.addEventListener('click', function () { doSend(text); });
                chips.appendChild(b);
            });
            box.appendChild(chips);
            el.messages.appendChild(box);
        }

        function renderMessages(list) {
            el.messages.textContent = '';
            if (!list.length) { renderEmpty(); return; }
            list.forEach(function (m) { el.messages.appendChild(buildMessage(m)); });
            scrollDown();
        }

        function removeEmpty() {
            var empty = el.messages.querySelector('.ai-empty');
            if (empty) empty.remove();
        }

        function showTyping() {
            var row = makeEl('div', 'ai-msg is-model');
            row.id = 'aiTyping';
            row.appendChild(makeEl('div', 'ai-avatar', 'AI'));
            var wrap = makeEl('div', 'ai-bubble-wrap');
            var bubble = makeEl('div', 'ai-bubble');
            var dots = makeEl('span', 'ai-typing');
            dots.setAttribute('aria-label', 'AI sedang menulis');
            dots.innerHTML = '<i></i><i></i><i></i>';
            bubble.appendChild(dots);
            wrap.appendChild(bubble);
            row.appendChild(wrap);
            el.messages.appendChild(row);
            scrollDown();
        }
        function hideTyping() {
            var t = $('aiTyping');
            if (t) t.remove();
        }

        /* ---------- riwayat (sidebar) ---------- */
        function renderHistory() {
            el.history.textContent = '';

            if (!cfg.loggedIn) {
                var guest = makeEl('div', 'ai-history-empty');
                guest.appendChild(document.createTextNode('Riwayat obrolan hanya tersedia untuk akun yang sudah masuk. '));
                var a = makeEl('a', '', 'Masuk sekarang');
                a.href = cfg.loginUrl;
                guest.appendChild(a);
                el.history.appendChild(guest);
                return;
            }
            if (!state.conversations.length) {
                el.history.appendChild(makeEl('div', 'ai-history-empty', 'Belum ada obrolan. Kirim pesan pertamamu dan obrolan akan muncul di sini.'));
                return;
            }

            state.conversations.forEach(function (c) {
                var item = makeEl('div', 'ai-conv' + (c.id === state.activeId ? ' is-active' : ''));

                var open = makeEl('button', 'ai-conv-open');
                open.type = 'button';
                open.title = c.title;
                if (c.is_pinned) {
                    var pinMark = makeEl('span', 'ai-conv-pin-mark');
                    pinMark.innerHTML = ICONS.pin;
                    open.appendChild(pinMark);
                }
                open.appendChild(makeEl('span', '', c.title));
                open.addEventListener('click', function () { openConversation(c.id); });
                item.appendChild(open);

                var actions = makeEl('div', 'ai-conv-actions');
                var pin = makeEl('button', 'ai-icon-btn' + (c.is_pinned ? ' is-on' : ''));
                pin.type = 'button';
                pin.title = c.is_pinned ? 'Lepas sematan' : 'Sematkan obrolan';
                pin.setAttribute('aria-label', pin.title);
                pin.innerHTML = ICONS.pin;
                pin.addEventListener('click', function () { togglePin(c.id); });
                actions.appendChild(pin);
                var rename = makeEl('button', 'ai-icon-btn');
                rename.type = 'button';
                rename.title = 'Ubah judul';
                rename.setAttribute('aria-label', rename.title);
                rename.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 16 17 3l4 4-13 13H4zM14 6l4 4"/></svg>';
                rename.addEventListener('click', function () {
                    var ask = window.swPrompt
                        ? window.swPrompt({
                            title: 'Ubah judul percakapan',
                            message: 'Masukkan judul baru (maksimal 80 karakter).',
                            defaultValue: c.title || '',
                            placeholder: 'Contoh: Wiring ESP32 & DHT22',
                            maxLength: 80,
                            confirmText: 'Simpan Judul',
                            cancelText: 'Batal'
                        })
                        : Promise.resolve(window.prompt('Judul percakapan (maksimal 80 karakter)', c.title));
                    ask.then(function (title) {
                        if (!title || !title.trim() || title.trim() === c.title) return;
                        request('PATCH', cfg.base + '/percakapan/' + encodeURIComponent(c.id) + '/judul', {title: title.trim()}).then(function (res) {
                            c.title = res.conversation.title;
                            if (state.activeId === c.id) setTitle(c.title);
                            renderHistory();
                            if (window.swToast) window.swToast('Judul percakapan diperbarui.', 'success');
                        }).catch(function (e) { setStatus('error', e.message); });
                    });
                });
                actions.appendChild(rename);

                var del = makeEl('button', 'ai-icon-btn danger');
                del.type = 'button';
                del.title = 'Hapus obrolan';
                del.setAttribute('aria-label', 'Hapus obrolan');
                del.innerHTML = ICONS.trash;
                var timer = null;
                del.addEventListener('click', function () {
                    if (!del.classList.contains('confirming')) {
                        del.classList.add('confirming');
                        del.textContent = 'Hapus?';
                        timer = setTimeout(function () {
                            del.classList.remove('confirming');
                            del.innerHTML = ICONS.trash;
                        }, 3000);
                        return;
                    }
                    clearTimeout(timer);
                    removeConversation(c.id);
                });
                actions.appendChild(del);

                item.appendChild(actions);
                el.history.appendChild(item);
            });
        }

        function sortConversations() {
            state.conversations.sort(function (a, b) {
                if (a.is_pinned !== b.is_pinned) return a.is_pinned ? -1 : 1;
                return String(b.updated_at || '').localeCompare(String(a.updated_at || ''));
            });
        }

        function setTitle(text) { el.title.textContent = text || 'Obrolan baru'; }

        function loadConversations() {
            if (!cfg.loggedIn) { renderHistory(); return Promise.resolve(); }
            return request('GET', cfg.base + '/percakapan').then(function (res) {
                state.conversations = res.data || [];
                renderHistory();
            }).catch(function () {
                el.history.textContent = '';
                el.history.appendChild(makeEl('div', 'ai-history-empty', 'Riwayat belum bisa dimuat saat ini. Obrolan baru tetap bisa dipakai.'));
            });
        }

        function openConversation(id) {
            if (state.sending) return;
            closeSidebar();
            request('GET', cfg.base + '/percakapan/' + encodeURIComponent(id)).then(function (res) {
                state.activeId = id;
                setTitle(res.conversation && res.conversation.title);
                renderMessages(res.messages || []);
                renderHistory();
                idleStatus();
            }).catch(function (e) {
                setStatus('error', e.message);
                if (e.status === 404) loadConversations();
            });
        }

        function newChat() {
            if (state.sending) return;
            state.activeId = null;
            state.guestHistory = [];
            setTitle('Obrolan baru');
            renderEmpty();
            renderHistory();
            closeSidebar();
            el.input.focus();
        }

        function togglePin(id) {
            request('PATCH', cfg.base + '/percakapan/' + encodeURIComponent(id) + '/pin').then(function (res) {
                state.conversations.forEach(function (c) { if (c.id === id) c.is_pinned = res.conversation.is_pinned; });
                sortConversations();
                renderHistory();
            }).catch(function (e) { setStatus('error', e.message); });
        }

        function removeConversation(id) {
            request('DELETE', cfg.base + '/percakapan/' + encodeURIComponent(id)).then(function () {
                state.conversations = state.conversations.filter(function (c) { return c.id !== id; });
                if (state.activeId === id) { state.activeId = null; setTitle('Obrolan baru'); renderEmpty(); }
                renderHistory();
            }).catch(function (e) { setStatus('error', e.message); });
        }

        /* ---------- kirim pesan ---------- */
        function setSending(on) {
            state.sending = on;
            el.input.disabled = on;
            syncSend();
        }
        function syncSend() {
            el.send.disabled = state.sending || el.input.value.trim() === '';
        }

        function doSend(text, isRetry) {
            text = String(text || '').trim();
            if (!text || state.sending) return;

            removeEmpty();
            if (!isRetry) el.messages.appendChild(buildMessage({ role: 'user', content: text }));
            el.input.value = '';
            autosize();
            setSending(true);
            setStatus('busy', 'AI sedang berpikir…');
            showTyping();
            scrollDown();

            var payload = { message: text };
            if (cfg.loggedIn) {
                if (state.activeId) payload.conversation_id = state.activeId;
            } else {
                payload.history = state.guestHistory.slice(-20);
            }

            request('POST', cfg.base + '/kirim', payload).then(function (res) {
                hideTyping();
                var msg = res.message;
                el.messages.appendChild(buildMessage(msg));
                scrollDown();

                if (!cfg.loggedIn) {
                    state.guestHistory.push({ role: 'user', content: text });
                    state.guestHistory.push({ role: 'model', content: msg.content });
                }

                if (res.conversation) {
                    state.activeId = res.conversation.id;
                    setTitle(res.conversation.title);
                    var found = false;
                    state.conversations.forEach(function (c) {
                        if (c.id === res.conversation.id) { c.title = res.conversation.title; c.updated_at = res.conversation.updated_at; found = true; }
                    });
                    if (!found) state.conversations.push(res.conversation);
                    sortConversations();
                    renderHistory();
                } else if (cfg.loggedIn) {
                    el.messages.appendChild(buildMessage({ role: 'model', isError: true, content: 'Jawaban ini belum tersimpan ke riwayat karena penyimpanan sedang bermasalah.' }));
                }

                var usedGroq = msg.model_used && msg.model_used.indexOf('gemini') === -1;
                setStatus(usedGroq ? 'fallback' : 'ok', (usedGroq ? 'Cadangan aktif: ' : '') + modelLabel(msg.model_used));
            }).catch(function (e) {
                hideTyping();
                el.messages.appendChild(buildMessage({ role: 'model', isError: true, content: e.message, retryText: text }));
                scrollDown();
                setStatus('error', 'Gagal menjawab');
            }).then(function () {
                setSending(false);
                el.input.focus();
            });
        }

        /* ---------- input ---------- */
        function autosize() {
            el.input.style.height = 'auto';
            el.input.style.height = Math.min(el.input.scrollHeight, 160) + 'px';
        }
        el.input.addEventListener('input', function () { autosize(); syncSend(); });
        el.input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) {
                e.preventDefault();
                doSend(el.input.value);
            }
        });
        el.form.addEventListener('submit', function (e) { e.preventDefault(); doSend(el.input.value); });
        el.newBtn.addEventListener('click', newChat);

        /* ---------- salin kode ---------- */
        el.messages.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('.ai-copy') : null;
            if (!btn) return;
            var codeEl = btn.closest('.ai-code').querySelector('code');
            var text = codeEl ? codeEl.textContent : '';
            var done = function () {
                btn.textContent = 'Tersalin';
                setTimeout(function () { btn.textContent = 'Salin'; }, 1600);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done, function () { fallbackCopy(text); done(); });
            } else { fallbackCopy(text); done(); }
        });
        function fallbackCopy(text) {
            var ta = document.createElement('textarea');
            ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
            document.body.appendChild(ta); ta.select();
            try { document.execCommand('copy'); } catch (err) { /* abaikan */ }
            ta.remove();
        }

        /* ---------- sidebar desktop (collapse) & mobile (drawer) ---------- */
        var SIDEBAR_KEY = 'sawangun_ai_sidebar_collapsed';
        function isDesktopView() { return window.innerWidth > 900; }
        function syncToggleState() {
            var expanded = isDesktopView() ? !app.classList.contains('sidebar-collapsed') : app.classList.contains('sidebar-open');
            el.toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            el.toggle.setAttribute('title', expanded ? 'Sembunyikan riwayat obrolan' : 'Tampilkan riwayat obrolan');
        }
        function openSidebar() { app.classList.add('sidebar-open'); syncToggleState(); }
        function closeSidebar() { app.classList.remove('sidebar-open'); syncToggleState(); }
        function setDesktopCollapsed(collapsed) {
            app.classList.toggle('sidebar-collapsed', collapsed);
            try { localStorage.setItem(SIDEBAR_KEY, collapsed ? '1' : '0'); } catch (err) { /* abaikan */ }
            syncToggleState();
        }
        try {
            if (isDesktopView() && localStorage.getItem(SIDEBAR_KEY) === '1') {
                app.classList.add('sidebar-collapsed');
            }
        } catch (err) { /* abaikan */ }
        syncToggleState();
        el.toggle.addEventListener('click', function () {
            if (isDesktopView()) {
                setDesktopCollapsed(!app.classList.contains('sidebar-collapsed'));
            } else {
                app.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
            }
        });
        window.addEventListener('resize', syncToggleState);
        el.backdrop.addEventListener('click', closeSidebar);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSidebar(); });

        /* ---------- mulai ---------- */
        idleStatus();
        renderEmpty();
        renderHistory();
        loadConversations();

        // Draf dari tab Pengajuan. Pengguna melengkapi dan mengirim sendiri.
        if (new URLSearchParams(window.location.search).get('draft') === 'komponen' && !el.input.value) {
            el.input.value = 'Bantu susun pengajuan komponen ke admin lab.\nNama komponen: \nSpesifikasi: \nJumlah: \nTujuan penggunaan: ';
            autosize();
            syncSend();
        }
    }

    return { markdownToHtml: markdownToHtml, escapeHtml: escapeHtml, boot: boot };
});
