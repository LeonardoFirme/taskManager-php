// public/assets/js/main.js

/**
 * Sistema de Toast Profissional
 */
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const colors = type === 'success'
        ? 'bg-gray-800 text-white dark:bg-gray-50 dark:text-gray-950'
        : 'bg-red-600 text-white';

    toast.className = `${colors} p-4 rounded-xl shadow-2xl flex items-center gap-3 animate-toast border border-white/10`;
    toast.innerHTML = `
        <span class="text-lg">${type === 'success' ? '✓' : '⚠'}</span>
        <span class="text-sm font-bold tracking-tight">${message}</span>
    `;

    container.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/**
 * Gerenciamento do Dropdown de Categoria
 */
const dropdownBtn = document.getElementById('category-dropdown-button');
const dropdownOptions = document.getElementById('category-options');
const categoryLabel = document.getElementById('category-label');
const categoryInput = document.getElementById('selected-category-id');

if (dropdownBtn) {
    dropdownBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdownOptions.classList.toggle('hidden');
    });
}

function selectCategory(id, name) {
    if (categoryInput && categoryLabel) {
        categoryInput.value = id;
        categoryLabel.innerText = name;
        categoryLabel.classList.remove('opacity-60');
        if (dropdownOptions) dropdownOptions.classList.add('hidden');
    }
}

/**
 * Funções de Modal (Anexos)
 */
function openModal(fileUrl) {
    const modal = document.getElementById('attachment-modal');
    const container = document.getElementById('modal-container');
    const content = document.getElementById('modal-content');
    const downloadBtn = document.getElementById('modal-download-btn'); // Link de download no HTML

    if (!modal || !content) return;

    // Atualiza o link de download se o botão existir
    if (downloadBtn) {
        downloadBtn.href = fileUrl;
    }

    const ext = fileUrl.split('.').pop().toLowerCase();
    content.innerHTML = ['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)
        ? `<img src="${fileUrl}" class="max-w-full max-h-[60vh] object-contain shadow-2xl rounded-lg">`
        : `<iframe src="${fileUrl}" class="w-full h-[65vh] rounded-lg" frameborder="0"></iframe>`;

    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.replace('opacity-0', 'opacity-100');
        container.classList.replace('scale-95', 'scale-100');
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('attachment-modal');
    const container = document.getElementById('modal-container');
    if (!modal || !container) return;

    modal.classList.replace('opacity-100', 'opacity-0');
    container.classList.replace('scale-100', 'scale-95');
    setTimeout(() => modal.classList.add('hidden'), 300);
}

/**
 * Listeners Globais
 */
window.addEventListener('click', (e) => {
    // Dropdown Categoria
    if (dropdownBtn && dropdownOptions && !dropdownBtn.contains(e.target) && !dropdownOptions.contains(e.target)) {
        dropdownOptions.classList.add('hidden');
    }

    // Modal Anexo - CORRIGIDO: fechamento ao clicar no fundo (overlay)
    const attModal = document.getElementById('attachment-modal');
    const attContainer = document.getElementById('modal-container'); // CORRIGIDO: de getacElementById para getElementById
    if (attModal && attContainer && e.target === attModal) {
        closeModal();
    }

    // Modal Confirmação Exclusão - CORRIGIDO: fechamento ao clicar no fundo
    const delModal = document.getElementById('delete-confirm-modal');
    const delContainer = document.getElementById('delete-modal-container');
    if (delModal && delContainer && e.target === delModal) {
        if (typeof closeDeleteModal === 'function') closeDeleteModal();
    }
});

/**
 * Busca
 */
const searchInput = document.getElementById('task-search');
if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();
        let visible = 0;
        document.querySelectorAll('.task-item').forEach(item => {
            const match = item.getAttribute('data-title').includes(term);
            item.style.display = match ? 'flex' : 'none';
            if (match) visible++;
        });
        const noResults = document.getElementById('no-results');
        if (noResults) noResults.classList.toggle('hidden', visible > 0);
    });
}

/**
 * Ações AJAX
 */
async function updateTaskStatus(id, isChecked) {
    const tokenInput = document.querySelector('input[name="csrf_token"]');
    if (!tokenInput) return;
    const token = tokenInput.value;

    try {
        const res = await fetch('/task/update-status', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ id, status: isChecked ? 'completed' : 'pending' })
        });
        const data = await res.json();
        if (data.success) {
            showToast('Status atualizado!');
            setTimeout(() => location.reload(), 800);
        }
    } catch (error) {
        showToast('Erro na requisição', 'error');
    }
}

/**
 * Modal de Confirmação de Exclusão
 */
async function deleteTask(id) {
    try {
        const res = await fetch(`/task/delete?id=${id}`, { method: 'GET' });
        if (res.ok) {
            showToast('Tarefa removida!');
            setTimeout(() => location.reload(), 800);
        }
    } catch (error) {
        showToast('Erro ao excluir', 'error');
    }
}