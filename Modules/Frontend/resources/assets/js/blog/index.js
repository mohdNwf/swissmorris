document.addEventListener('DOMContentLoaded', function () {
    const input = document.querySelector('.blog-search-card .search-input');
    const clearBtn = document.querySelector('.blog-search-card .search-clear-btn');
    if (!input || !clearBtn) return;

    const toggleClear = () => clearBtn.classList.toggle('d-none', input.value.trim() === '' && clearBtn.dataset.active !== '1');

    input.addEventListener('input', toggleClear);

    clearBtn.addEventListener('click', function () {
        if (clearBtn.dataset.active === '1') {
            window.location.href = clearBtn.dataset.clearUrl;
            return;
        }
        input.value = '';
        toggleClear();
        input.focus();
    });
});
