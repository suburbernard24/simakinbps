(function () {
    'use strict';

    const ROLE_RANK = {
        'administrator': 0,
        'admin': 0,
        'kepala bps': 1,
        'kepala_bps': 1,
        'ketua tim': 2,
        'ketua_tim': 2,
        'anggota tim': 3,
        'pegawai': 3,
        'anggota_tim': 3
    };

    const STATUS_RANK = {
        'menunggu persetujuan': 1,
        'menunggu': 1,
        'belum dinilai': 1,
        'belum_dinilai': 1,
        'perlu perbaikan': 2,
        'perlu_perbaikan': 2,
        'draft': 2,
        'diajukan': 2,
        'terjadwal': 2,
        'berjalan': 3,
        'dipanggil': 3,
        'aktif': 4,
        'sudah dinilai': 4,
        'sudah_dinilai': 4,
        'disetujui': 5,
        'selesai': 5,
        'tidak berlaku': 6,
        'tidak_berlaku': 6,
        'nonaktif': 6,
        'ditolak': 6
    };

    const ID_MONTHS = {
        jan: 1, januari: 1,
        feb: 2, februari: 2,
        mar: 3, maret: 3,
        apr: 4, april: 4,
        mei: 5, may: 5,
        jun: 6, juni: 6,
        jul: 7, juli: 7,
        agu: 8, ags: 8, agustus: 8, aug: 8,
        sep: 9, september: 9,
        okt: 10, oktober: 10, oct: 10,
        nov: 11, november: 11,
        des: 12, desember: 12, dec: 12
    };

    let activePopover = null;

    function closeActivePopover() {
        if (activePopover) {
            activePopover.remove();
            activePopover = null;
        }
    }

    document.addEventListener('click', (e) => {
        if (activePopover && !activePopover.contains(e.target) && !e.target.closest('[data-simakin-filter-btn]')) {
            closeActivePopover();
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeActivePopover();
    });
    window.addEventListener('scroll', closeActivePopover, true);

    function parseDateValue(raw) {
        if (!raw) return 0;
        const s = String(raw).trim();
        if (!s || s === '-') return 0;

        // ISO YYYY-MM-DD or YYYY-MM-DD HH:MM:SS
        const isoMatch = s.match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2})(?::(\d{2}))?)?/);
        if (isoMatch) {
            return Date.UTC(
                parseInt(isoMatch[1], 10),
                parseInt(isoMatch[2], 10) - 1,
                parseInt(isoMatch[3], 10),
                parseInt(isoMatch[4] || '0', 10),
                parseInt(isoMatch[5] || '0', 10),
                parseInt(isoMatch[6] || '0', 10)
            );
        }

        // Indonesian format: "03 Des 2026" or "12 Januari 2026"
        const idMatch = s.match(/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/);
        if (idMatch) {
            const m = ID_MONTHS[idMatch[2].toLowerCase()];
            if (m) {
                return Date.UTC(parseInt(idMatch[3], 10), m - 1, parseInt(idMatch[1], 10));
            }
        }

        const parsed = Date.parse(s);
        return isNaN(parsed) ? 0 : parsed;
    }

    function getCellText(cell) {
        if (!cell) return '';
        const explicit = cell.getAttribute('data-sort-value');
        if (explicit !== null) return explicit.trim();
        return (cell.textContent || '').replace(/\s+/g, ' ').trim();
    }

    function getFilterText(cell) {
        if (!cell) return '';
        const explicit = cell.getAttribute('data-filter-value');
        if (explicit !== null) return explicit.trim();
        return getCellText(cell);
    }

    function detectType(headerText, th) {
        const explicit = th.getAttribute('data-sort');
        if (explicit) return explicit;

        const lower = headerText.toLowerCase();
        if (lower.includes('aksi') || lower.includes('action') || lower === 'dokumen') return 'none';
        if (lower === 'no' || lower === '#' || lower.includes('peringkat') || lower.includes('urutan') || lower.includes('no urut')) return 'number';
        if (lower.includes('nip')) return 'nip';
        if ((lower === 'role' || lower.includes('role tim')) && !lower.includes('jabatan')) return 'role';
        if (lower.includes('tanggal') || lower.includes('tgl') || lower.includes('waktu persetujuan') || lower.includes('jadwal') || lower.includes('dibuat')) return 'date';
        if (lower.includes('status') || lower.includes('tindakan')) return 'status';
        if (
            lower.includes('jumlah') || lower.includes('total') || lower.includes('skor') ||
            lower.includes('kuantitas') || lower.includes('kualitas') || lower.includes('nilai') ||
            lower.includes('target') || lower.includes('realisasi') || lower.includes('estimasi') ||
            lower.includes('honor') || lower.includes('jam') || lower.includes('hari') ||
            lower.includes('rating') || lower.includes('beban') || lower.includes('capaian') ||
            lower.includes('kredit') || lower.includes('libur')
        ) {
            return 'number';
        }
        return 'text';
    }

    function detectFilterType(headerText, sortType, th) {
        const explicit = th.getAttribute('data-filter');
        if (explicit) return explicit;
        if (sortType === 'none' || headerText.trim().toLowerCase() === 'no') return 'none';
        if (sortType === 'date') return 'date';
        if (sortType === 'role' || sortType === 'status' || headerText.toLowerCase().includes('tim') || headerText.toLowerCase().includes('jenis')) {
            return 'select';
        }
        return 'text';
    }

    function compareValues(aVal, bVal, type) {
        if (type === 'number') {
            const numA = parseFloat(String(aVal).replace(/[^0-9.-]/g, '')) || 0;
            const numB = parseFloat(String(bVal).replace(/[^0-9.-]/g, '')) || 0;
            return numA - numB;
        }
        if (type === 'nip') {
            return String(aVal).localeCompare(String(bVal), 'en', { numeric: false });
        }
        if (type === 'date') {
            return parseDateValue(aVal) - parseDateValue(bVal);
        }
        if (type === 'role') {
            const rA = ROLE_RANK[String(aVal).toLowerCase()] ?? 99;
            const rB = ROLE_RANK[String(bVal).toLowerCase()] ?? 99;
            return rA !== rB ? rA - rB : String(aVal).localeCompare(String(bVal), 'id', { sensitivity: 'base' });
        }
        if (type === 'status') {
            const sA = STATUS_RANK[String(aVal).toLowerCase()] ?? 99;
            const sB = STATUS_RANK[String(bVal).toLowerCase()] ?? 99;
            return sA !== sB ? sA - sB : String(aVal).localeCompare(String(bVal), 'id', { sensitivity: 'base' });
        }
        return String(aVal).localeCompare(String(bVal), 'id', { sensitivity: 'base', numeric: true });
    }

    function enhanceTable(table) {
        if (table.dataset.simakinInitialized === '1') return;
        const thead = table.querySelector('thead');
        const tbody = table.querySelector('tbody');
        if (!thead || !tbody) return;

        const headerRows = thead.querySelectorAll('tr');
        if (headerRows.length !== 1) return; // Skip complex multi-row headers (e.g. print docs)
        const ths = Array.from(headerRows[0].querySelectorAll('th'));
        if (ths.length === 0) return;

        // Skip tables inside Alpine x-for dynamic modals with templates unless explicitly opted-in
        if (tbody.querySelector('template[x-for]')) return;

        table.dataset.simakinInitialized = '1';

        const dataRows = Array.from(tbody.querySelectorAll('tr')).filter((tr) => {
            const cells = tr.querySelectorAll('td');
            return !(cells.length === 1 && cells[0].hasAttribute('colspan'));
        });
        const emptyRow = Array.from(tbody.querySelectorAll('tr')).find((tr) => {
            const cells = tr.querySelectorAll('td');
            return cells.length === 1 && cells[0].hasAttribute('colspan');
        });

        dataRows.forEach((tr, idx) => {
            tr.dataset.simakinOrigIndex = String(idx);
        });

        const state = {
            sortCol: -1,
            sortDir: '', // '', 'asc', 'desc'
            filters: {}  // colIndex => { type, value, start, end }
        };

        // Create compact Reset Filter / Status bar above table container
        const wrapper = table.closest('.overflow-x-auto') || table.parentElement;
        const statusBar = document.createElement('div');
        statusBar.className = 'hidden px-4 py-2 bg-blue-50/70 border-b border-blue-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-600';
        statusBar.innerHTML = `
            <span class="font-semibold flex items-center gap-1.5">
                <i class="fa-solid fa-filter text-bps-blue"></i>
                <span data-simakin-summary></span>
            </span>
            <button type="button" data-simakin-reset class="px-2.5 py-1 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold text-[11px] transition cursor-pointer flex items-center gap-1">
                <i class="fa-solid fa-rotate-left text-[10px]"></i> Reset Filter
            </button>
        `;
        wrapper.parentNode.insertBefore(statusBar, wrapper);

        let noMatchRow = document.createElement('tr');
        noMatchRow.className = 'hidden';
        noMatchRow.innerHTML = `<td colspan="${ths.length}" class="py-8 text-center text-slate-400 text-xs">Tidak ada data yang cocok dengan filter kolom yang dipilih.</td>`;
        if (dataRows.length > 0) {
            tbody.appendChild(noMatchRow);
        }

        function applyAll() {
            const activeFilterEntries = Object.entries(state.filters).filter(([, f]) => {
                if (!f) return false;
                if (f.type === 'date') return Boolean(f.start || f.end);
                return Boolean(f.value && f.value.trim() !== '');
            });

            let visibleCount = 0;
            dataRows.forEach((tr) => {
                const cells = tr.querySelectorAll('td');
                let visible = true;

                for (const [colIdxStr, f] of activeFilterEntries) {
                    const colIdx = parseInt(colIdxStr, 10);
                    const cell = cells[colIdx];
                    const cellText = getFilterText(cell);

                    if (f.type === 'date') {
                        const ts = parseDateValue(getCellText(cell));
                        if (f.start) {
                            const startTs = parseDateValue(f.start);
                            if (!ts || ts < startTs) { visible = false; break; }
                        }
                        if (f.end) {
                            const endTs = parseDateValue(f.end) + 86399999;
                            if (!ts || ts > endTs) { visible = false; break; }
                        }
                    } else if (f.type === 'select') {
                        if (cellText.toLowerCase() !== f.value.trim().toLowerCase()) {
                            visible = false;
                            break;
                        }
                    } else {
                        if (!cellText.toLowerCase().includes(f.value.trim().toLowerCase())) {
                            visible = false;
                            break;
                        }
                    }
                }

                tr.style.display = visible ? '' : 'none';
                if (visible) visibleCount++;
            });

            // Sort rows
            const sortedRows = [...dataRows].sort((a, b) => {
                if (!state.sortDir || state.sortCol < 0) {
                    return parseInt(a.dataset.simakinOrigIndex, 10) - parseInt(b.dataset.simakinOrigIndex, 10);
                }
                const th = ths[state.sortCol];
                const type = th.dataset.resolvedSortType || 'text';
                const valA = getCellText(a.querySelectorAll('td')[state.sortCol]);
                const valB = getCellText(b.querySelectorAll('td')[state.sortCol]);
                const cmp = compareValues(valA, valB, type);
                return state.sortDir === 'asc' ? cmp : -cmp;
            });

            sortedRows.forEach((tr) => tbody.appendChild(tr));
            if (dataRows.length > 0) {
                tbody.appendChild(noMatchRow);
                noMatchRow.classList.toggle('hidden', visibleCount > 0);
            }
            if (emptyRow) tbody.appendChild(emptyRow);

            // Update header icons
            ths.forEach((th, idx) => {
                const sortIcon = th.querySelector('[data-simakin-sort-icon]');
                if (sortIcon) {
                    if (state.sortCol === idx && state.sortDir === 'asc') {
                        sortIcon.innerHTML = '<i class="fa-solid fa-sort-up text-bps-blue"></i>';
                    } else if (state.sortCol === idx && state.sortDir === 'desc') {
                        sortIcon.innerHTML = '<i class="fa-solid fa-sort-down text-bps-blue"></i>';
                    } else {
                        sortIcon.innerHTML = '<i class="fa-solid fa-sort text-slate-300"></i>';
                    }
                }

                const filterBtn = th.querySelector('[data-simakin-filter-btn]');
                if (filterBtn) {
                    const f = state.filters[idx];
                    const active = f && (f.type === 'date' ? (f.start || f.end) : (f.value && f.value.trim() !== ''));
                    filterBtn.classList.toggle('text-bps-blue', Boolean(active));
                    filterBtn.classList.toggle('bg-blue-50', Boolean(active));
                    filterBtn.classList.toggle('text-slate-400', !active);
                }
            });

            // Toggle status bar
            const hasAny = activeFilterEntries.length > 0 || state.sortDir !== '';
            statusBar.classList.toggle('hidden', !hasAny);
            if (hasAny) {
                const summaryEl = statusBar.querySelector('[data-simakin-summary]');
                summaryEl.textContent = `Menampilkan ${visibleCount} dari ${dataRows.length} data` +
                    (state.sortDir ? ` • Urut ${ths[state.sortCol].dataset.origLabel} (${state.sortDir.toUpperCase()})` : '');
            }
        }

        statusBar.querySelector('[data-simakin-reset]').addEventListener('click', () => {
            state.sortCol = -1;
            state.sortDir = '';
            state.filters = {};
            closeActivePopover();
            applyAll();
        });

        ths.forEach((th, colIdx) => {
            const labelText = (th.textContent || '').replace(/\s+/g, ' ').trim();
            th.dataset.origLabel = labelText;

            const sortType = detectType(labelText, th);
            th.dataset.resolvedSortType = sortType;
            const filterType = detectFilterType(labelText, sortType, th);

            if (sortType === 'none' && filterType === 'none') return;

            const isCenter = th.classList.contains('text-center');
            const isRight = th.classList.contains('text-right');
            const justify = isCenter ? 'justify-center' : (isRight ? 'justify-end' : 'justify-start');

            th.innerHTML = '';
            const wrap = document.createElement('div');
            wrap.className = `inline-flex items-center gap-1 ${justify} w-full`;

            if (sortType !== 'none') {
                const sortBtn = document.createElement('button');
                sortBtn.type = 'button';
                sortBtn.className = 'inline-flex items-center gap-1 hover:text-bps-blue transition-colors cursor-pointer text-left font-inherit uppercase';
                sortBtn.title = `Urutkan ${labelText}`;
                sortBtn.innerHTML = `<span>${labelText}</span><span data-simakin-sort-icon class="text-[10px]"><i class="fa-solid fa-sort text-slate-300"></i></span>`;
                sortBtn.addEventListener('click', () => {
                    if (state.sortCol !== colIdx) {
                        state.sortCol = colIdx;
                        state.sortDir = 'asc';
                    } else if (state.sortDir === 'asc') {
                        state.sortDir = 'desc';
                    } else if (state.sortDir === 'desc') {
                        state.sortCol = -1;
                        state.sortDir = '';
                    } else {
                        state.sortDir = 'asc';
                    }
                    applyAll();
                });
                wrap.appendChild(sortBtn);
            } else {
                const lbl = document.createElement('span');
                lbl.textContent = labelText;
                wrap.appendChild(lbl);
            }

            if (filterType !== 'none' && dataRows.length > 0) {
                const fBtn = document.createElement('button');
                fBtn.type = 'button';
                fBtn.setAttribute('data-simakin-filter-btn', '1');
                fBtn.className = 'p-1 rounded-md text-slate-400 hover:text-slate-600 hover:bg-slate-200/70 transition cursor-pointer shrink-0';
                fBtn.title = `Filter ${labelText}`;
                fBtn.innerHTML = '<i class="fa-solid fa-filter text-[9px]"></i>';

                fBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const wasSame = activePopover && activePopover.dataset.colIdx === String(colIdx) && activePopover.dataset.tableId === (table.dataset.simakinId || '');
                    closeActivePopover();
                    if (wasSame) return;

                    if (!table.dataset.simakinId) {
                        table.dataset.simakinId = 'tbl_' + Math.random().toString(36).slice(2, 9);
                    }

                    const pop = document.createElement('div');
                    pop.dataset.colIdx = String(colIdx);
                    pop.dataset.tableId = table.dataset.simakinId;
                    pop.className = 'bg-white rounded-2xl border border-slate-200 shadow-2xl p-3 text-left normal-case tracking-normal text-xs text-slate-700 space-y-2.5';

                    const rect = fBtn.getBoundingClientRect();
                    const left = Math.min(Math.max(8, rect.left), window.innerWidth - 250);
                    const top = Math.min(rect.bottom + 6, window.innerHeight - 200);
                    pop.style.cssText = `position:fixed;left:${left}px;top:${top}px;z-index:90;width:236px;`;

                    const currentFilter = state.filters[colIdx] || { type: filterType, value: '', start: '', end: '' };

                    const title = document.createElement('p');
                    title.className = 'text-[10px] font-extrabold uppercase tracking-wider text-slate-400';
                    title.textContent = `Filter ${labelText}`;
                    pop.appendChild(title);

                    if (filterType === 'select') {
                        const sel = document.createElement('select');
                        sel.className = 'w-full text-xs font-semibold px-2.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50';
                        const allOpt = document.createElement('option');
                        allOpt.value = '';
                        allOpt.textContent = 'Semua';
                        sel.appendChild(allOpt);

                        const uniqueVals = Array.from(new Set(
                            dataRows.map((tr) => getFilterText(tr.querySelectorAll('td')[colIdx])).filter((v) => v !== '')
                        )).sort((a, b) => a.localeCompare(b, 'id', { sensitivity: 'base' }));

                        uniqueVals.forEach((v) => {
                            const o = document.createElement('option');
                            o.value = v;
                            o.textContent = v;
                            if (currentFilter.value === v) o.selected = true;
                            sel.appendChild(o);
                        });
                        sel.addEventListener('change', () => {
                            state.filters[colIdx] = { type: 'select', value: sel.value };
                            applyAll();
                        });
                        pop.appendChild(sel);
                    } else if (filterType === 'date') {
                        const sInput = document.createElement('input');
                        sInput.type = 'date';
                        sInput.value = currentFilter.start || '';
                        sInput.className = 'w-full text-xs font-semibold px-2.5 py-1.5 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-bps-blue';

                        const eInput = document.createElement('input');
                        eInput.type = 'date';
                        eInput.value = currentFilter.end || '';
                        eInput.className = 'w-full text-xs font-semibold px-2.5 py-1.5 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-bps-blue';

                        const onDateChange = () => {
                            state.filters[colIdx] = { type: 'date', start: sInput.value, end: eInput.value };
                            applyAll();
                        };
                        sInput.addEventListener('change', onDateChange);
                        eInput.addEventListener('change', onDateChange);
                        pop.appendChild(sInput);
                        pop.appendChild(eInput);
                    } else {
                        const inp = document.createElement('input');
                        inp.type = 'text';
                        inp.value = currentFilter.value || '';
                        inp.placeholder = `Cari ${labelText.toLowerCase()}...`;
                        inp.className = 'w-full text-xs font-semibold px-2.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none';
                        inp.addEventListener('input', () => {
                            state.filters[colIdx] = { type: 'text', value: inp.value };
                            applyAll();
                        });
                        pop.appendChild(inp);
                        setTimeout(() => inp.focus(), 20);
                    }

                    const footer = document.createElement('div');
                    footer.className = 'flex items-center justify-between pt-1';
                    const clearBtn = document.createElement('button');
                    clearBtn.type = 'button';
                    clearBtn.className = 'px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-bold cursor-pointer';
                    clearBtn.textContent = 'Hapus';
                    clearBtn.addEventListener('click', () => {
                        delete state.filters[colIdx];
                        closeActivePopover();
                        applyAll();
                    });

                    const doneBtn = document.createElement('button');
                    doneBtn.type = 'button';
                    doneBtn.className = 'px-3 py-1 rounded-lg bg-bps-blue hover:bg-bps-dark text-white text-[11px] font-bold cursor-pointer';
                    doneBtn.textContent = 'Tutup';
                    doneBtn.addEventListener('click', closeActivePopover);

                    footer.appendChild(clearBtn);
                    footer.appendChild(doneBtn);
                    pop.appendChild(footer);

                    document.body.appendChild(pop);
                    activePopover = pop;
                });

                wrap.appendChild(fBtn);
            }

            th.appendChild(wrap);
        });
    }

    function initAll() {
        document.querySelectorAll('table[data-simakin-table]').forEach(enhanceTable);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    window.SimakinTable = { initAll, enhanceTable };
})();
