document.addEventListener('DOMContentLoaded', function () {
    const searchInputs = document.querySelectorAll('[data-table-search]');

    searchInputs.forEach(function (input) {
        const targetSelector = input.getAttribute('data-table-search');
        const table = document.querySelector(targetSelector);
        if (!table) return;

        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        const dataRows = Array.from(tbody.querySelectorAll('tr')).filter(function (row) {
            return !row.hasAttribute('data-empty-row') && !row.hasAttribute('data-search-empty');
        });

        let emptySearchRow = tbody.querySelector('[data-search-empty]');
        if (!emptySearchRow) {
            const colCount = table.querySelectorAll('thead th').length || 1;
            emptySearchRow = document.createElement('tr');
            emptySearchRow.setAttribute('data-search-empty', '1');
            emptySearchRow.className = 'd-none';
            emptySearchRow.innerHTML =
                '<td colspan="' + colCount + '" class="text-center text-muted py-3">Data tidak ditemukan sesuai kata kunci pencarian.</td>';
            tbody.appendChild(emptySearchRow);
        }

        function applyFilter() {
            const keyword = input.value.trim().toLowerCase();
            let visibleCount = 0;

            dataRows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                const isMatch = keyword === '' || text.indexOf(keyword) !== -1;
                row.classList.toggle('d-none', !isMatch);
                if (isMatch) visibleCount++;
            });

            if (dataRows.length === 0) {
                emptySearchRow.classList.add('d-none');
                return;
            }

            emptySearchRow.classList.toggle('d-none', visibleCount > 0);
        }

        input.addEventListener('input', applyFilter);
        input.addEventListener('keyup', applyFilter);

        const parentGroup = input.closest('.input-group');
        if (parentGroup) {
            const searchBtn = parentGroup.querySelector('[data-run-search]');
            if (searchBtn) {
                searchBtn.addEventListener('click', function () {
                    applyFilter();
                    input.focus();
                });
            }

            const clearBtn = parentGroup.querySelector('[data-clear-search]');
            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    applyFilter();
                    input.focus();
                });
            }
        }
    });
});