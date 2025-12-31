@extends('backend.layout.main')
@section('main')
<!-- Header Section -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Kelola Kategori</h1>
        <p class="text-gray-600 text-sm">Kelola kategori produk dan layanan</p>
    </div>
    <div class="flex space-x-3">
        <button id="import-categories-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
            <i class="fas fa-file-import"></i>
            <span>Import Kategori</span>
        </button>
        <button id="add-category-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Categories -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Kategori</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-categories">0</h3>
                <div class="flex items-center">
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-tags mr-0.5 text-xs"></i>Kategori
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-400 to-green-600 p-2 rounded-lg shadow">
                <i class="fas fa-tags text-white"></i>
            </div>
        </div>
    </div>

    <!-- Active Categories -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Kategori Aktif</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="active-categories">0</h3>
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-check-circle mr-0.5 text-xs"></i>Aktif
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 p-2 rounded-lg shadow">
                <i class="fas fa-check-circle text-white"></i>
            </div>
        </div>
    </div>

    <!-- Products per Category -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Rata-rata Produk</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="avg-products">0</h3>
                <div class="flex items-center">
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-box mr-0.5 text-xs"></i>Produk
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-400 to-purple-600 p-2 rounded-lg shadow">
                <i class="fas fa-chart-bar text-white"></i>
            </div>
        </div>
    </div>

    <!-- Popular Category -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Kategori Terpopuler</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="popular-category">-</h3>
                <div class="flex items-center">
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-fire mr-0.5 text-xs"></i>Populer
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 p-2 rounded-lg shadow">
                <i class="fas fa-fire text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Categories Table -->
<div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden mb-8">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Dibuat</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="categories-table-body">
                <!-- Data kategori akan dimuat lewat AJAX -->
            </tbody>
        </table>
    </div>
</div>


<!-- Modal Tambah/Edit Kategori -->
<div id="category-modal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800" id="category-modal-title">Tambah Kategori Baru</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="category-form" class="space-y-4">
                <input type="hidden" name="category_id" id="category_id">

                <!-- Nama Kategori -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori *</label>
                    <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg 
                    focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" 
                    placeholder="Contoh: AI Tools, Design Tools" required>
                </div>
                
                <!-- Slug -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                    <input type="text" name="slug" class="w-full px-3 py-2 border border-gray-300 rounded-lg 
                    focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" 
                    placeholder="Contoh: ai-tools, design-tools" required>
                    <p class="text-xs text-gray-500 mt-1">Slug akan otomatis terisi saat mengetik nama kategori</p>
                </div>
                
                <!-- Icon FontAwesome -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Icon FontAwesome</label>
                    <input type="text" name="icon" id="icon" class="w-full px-3 py-2 border border-gray-300 rounded-lg 
                    focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" 
                    placeholder="Contoh: fa-solid fa-robot">
                    <p class="text-xs text-gray-500 mt-1">Gunakan class Font Awesome, misalnya <code>fa-solid fa-cog</code> atau <code>fa-brands fa-figma</code>.</p>
                </div>
                <div class="flex items-center space-x-2 mt-2">
  <div class="w-10 h-10 flex items-center justify-center rounded-lg text-white bg-gradient-to-r from-indigo-400 to-indigo-600">
    <i id="icon-preview" class="fas fa-tag"></i>
  </div>
  <small>Preview Icon</small>
</div>

                
                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg 
                    focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" 
                    placeholder="Deskripsi singkat tentang kategori..."></textarea>
                </div>
                
                <!-- Warna dan Status -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Warna Kategori</label>
                        <input type="color" value="#6366f1" name="color" id="color" class="w-full px-3 py-2 border border-gray-300 rounded-lg 
                        focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" 
                        placeholder="Contoh: purple atau #9333ea">
                        <p class="text-xs text-gray-500 mt-1">Isi dengan nama warna Tailwind atau kode hex.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="form-select w-full px-3 py-2 border border-gray-300 rounded-lg 
                        focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                
                <!-- Featured -->
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="featured_category" id="featured_category" 
                    class="rounded text-purple-600 focus:ring-purple-500">
                    <label for="featured_category" class="text-sm font-medium text-gray-700">
                        Tampilkan sebagai kategori unggulan
                    </label>
                </div>
                
                <!-- Tombol -->
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 close-modal">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Hapus Kategori -->
<div id="delete-modal" class="modal">
    <div class="modal-content" style="max-width: 400px;">
        <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            
            <h3 class="text-lg font-bold text-gray-800 text-center mb-2">Hapus Kategori</h3>
            <p class="text-gray-600 text-center mb-6" id="delete-message">
                Apakah Anda yakin ingin menghapus kategori ini? Tindakan ini tidak dapat dibatalkan.
            </p>
            
            <div class="flex justify-center space-x-3">
                <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 close-modal">Batal</button>
                <button type="button" id="confirm-delete" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .stats-card {
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        backdrop-filter: blur(5px);
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        transform: scale(0.9);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .modal.active .modal-content {
        transform: scale(1);
        opacity: 1;
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
</style>
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

document.addEventListener('DOMContentLoaded', function () {
    // Elemen utama
    const categoriesTableBody = document.getElementById('categories-table-body');
    const categoryModal = document.getElementById('category-modal');
    const addCategoryBtn = document.getElementById('add-category-btn');
    const categoryForm = document.getElementById('category-form');
    const iconInput = document.getElementById('icon');
    const colorInput = document.getElementById('color');
    const iconPreview = document.getElementById('icon-preview');

    let categories = [];

     if (!iconInput || !iconPreview || !colorInput) {
        console.error("Elemen input icon / color tidak ditemukan di DOM.");
        return;
    }
    // 🔹 Preview icon & warna langsung saat diketik
      iconInput.addEventListener('input', () => {
        const val = iconInput.value.trim();
        // Pastikan tidak menghapus class bawaan
        iconPreview.className = val || 'fas fa-tag';
    });

     colorInput.addEventListener('input', () => {
        const val = colorInput.value.trim();
        iconPreview.parentElement.style.background = val || '#6366f1';
    });


    // 🔹 Modal tambah kategori
    addCategoryBtn.addEventListener('click', () => {
        categoryForm.reset();
        document.getElementById('category_id').value = '';
        document.getElementById('category-modal-title').textContent = 'Tambah Kategori Baru';
        openModal(categoryModal);
    });

    // 🔹 Generate slug otomatis dari nama
    const categoryNameInput = categoryForm.querySelector('input[name="name"]');
    const categorySlugInput = categoryForm.querySelector('input[name="slug"]');
    categoryNameInput.addEventListener('input', function () {
    if (!categoryForm.querySelector('input[name="category_id"]').value) {
        categorySlugInput.value = generateSlug(this.value);
    }
});


    function generateSlug(name) {
        return name
            .toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
    }


    function loadCategories() {
    fetch("/backend/categories?ajax=true")
        .then(response => response.json())
        .then(data => {
            if (data.success && data.categories) {
                categories = data.categories.map(cat => ({
                    ...cat,
                    icon: cat.icon || 'fas fa-tag',
                    color: cat.color || '#6366f1',
                }));

                renderCategories();
                updateStatistics();
            } else {
                console.warn('⚠️ Data kategori kosong atau format salah:', data);
            }
        })
        .catch(err => {
            console.error('❌ Gagal memuat kategori:', err);
        });
}



    // 🔹 Render daftar kategori ke tabel
    function renderCategories() {
    const categoriesTableBody = document.getElementById('categories-table-body');
    categoriesTableBody.innerHTML = '';

    categories.forEach(category => {
        const color = category.color || '#6366f1';
        const icon = category.icon || 'fas fa-tag';
        const isActive = category.status == 1 || category.status === 'active';

        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="px-4 py-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white" 
                         style="background: ${color}">
                        <i class="${icon}"></i>
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">${category.name}</div>
                        <div class="text-gray-500 text-sm">${category.slug}</div>
                    </div>
                </div>
            </td>
            <td class="px-4 py-3 text-sm text-gray-600">${category.description || '-'}</td>
            <td class="px-4 py-3">${category.products_count ?? 0} Produk</td>
            <td class="px-4 py-3">
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium ${
                    isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                }">${isActive ? 'Aktif' : 'Nonaktif'}</span>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500">${formatDate(category.created_at)}</td>
            <td class="px-4 py-3">
                <div class="flex items-center space-x-2">
                    <button class="text-blue-600 hover:text-blue-800 edit-category" data-id="${category.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="text-red-600 hover:text-red-800 delete-category" data-id="${category.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;

        categoriesTableBody.appendChild(row);
    });
}



    // 🔹 Format tanggal
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    }

    // 🔹 Statistik kategori
    function updateStatistics() {
        const totalCategories = categories.length;
        const activeCategories = categories.filter(cat => cat.status === 'active' || cat.status == 1).length;
        const totalProducts = categories.reduce((total, cat) => total + (cat.products_count || 0), 0);
        const avgProducts = totalCategories > 0 ? Math.round(totalProducts / totalCategories) : 0;
        const popularCategory = categories.length > 0
            ? categories.reduce((prev, current) =>
                (prev.products_count > current.products_count) ? prev : current).name
            : '-';

        document.getElementById('total-categories').textContent = totalCategories;
        document.getElementById('active-categories').textContent = activeCategories;
        document.getElementById('avg-products').textContent = avgProducts;
        document.getElementById('popular-category').textContent = popularCategory;
    }

    // 🔹 Edit kategori
    function editCategory(categoryId) {
        const category = categories.find(cat => cat.id == categoryId);
        if (!category) return;

        categoryForm.querySelector('input[name="category_id"]').value = category.id;
        categoryForm.querySelector('input[name="name"]').value = category.name;
        categoryForm.querySelector('input[name="slug"]').value = category.slug;
        categoryForm.querySelector('textarea[name="description"]').value = category.description || '';
        categoryForm.querySelector('input[name="icon"]').value = category.icon || '';
        categoryForm.querySelector('input[name="color"]').value = category.color || '';
        categoryForm.querySelector('select[name="status"]').value = category.status;
        categoryForm.querySelector('input[name="featured_category"]').checked = category.featured;

        document.getElementById('category-modal-title').textContent = 'Edit Kategori';
        openModal(categoryModal);
    }

    // 🔹 Hapus kategori
    async function deleteCategory(id) {
    if (!confirm('Yakin mau hapus kategori ini?')) return;

    try {
        const formData = new FormData();
        formData.append('_method', 'DELETE'); // Laravel butuh spoofing method

        const response = await fetch(`/backend/categories/${id}`, { 
            method: 'POST', // tetap POST karena pakai spoof _method
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            loadCategories();
        } else {
            alert('❌ Gagal menghapus kategori.');
        }
    } catch (err) {
        console.error('❌ Error:', err);
    }
}



    // 🔹 Klik edit/delete handler
    document.addEventListener('click', function (e) {
        if (e.target.closest('.delete-category')) {
            deleteCategory(e.target.closest('.delete-category').dataset.id);
        } else if (e.target.closest('.edit-category')) {
            editCategory(e.target.closest('.edit-category').dataset.id);
        }
    });

    // 🔹 Modal control
    function openModal(modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', (e) => {
            const modal = e.target.closest('.modal');
            closeModal(modal);
        });
    });

    // 🔹 Submit form kategori
    // 🟢 Submit form (tambah/edit kategori)
categoryForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(categoryForm);
    const id = formData.get('category_id'); // ✅ deklarasi ID di sini

    const icon = document.getElementById('icon').value.trim() || 'fas fa-tag';
    const color = document.getElementById('color').value.trim() || '#6366f1';
    const nameInput = document.querySelector('input[name="name"]');
const slugInput = document.querySelector('input[name="slug"]');
const iconInput = document.getElementById('icon');
const colorInput = document.getElementById('color');
const descriptionInput = document.querySelector('textarea[name="description"]');
const statusInput = document.getElementById('status');
const featuredInput = document.getElementById('featured_category');

const data = {
    name: nameInput ? nameInput.value : '',
    slug: slugInput ? slugInput.value : '',
    description: descriptionInput ? descriptionInput.value : '',
    status: statusInput ? statusInput.value : 'active',
    featured_category: featuredInput ? featuredInput.checked : false,
    icon: iconInput ? iconInput.value : 'fas fa-tag',
    color: colorInput ? colorInput.value : '#6366f1'
};


    // Tambahkan ke formData agar ikut ke backend
    formData.append('icon', icon);
    formData.append('color', color);

    const url = id && id !== "" 
        ? `/backend/categories/${id}?_method=PUT` 
        : `/backend/categories`;

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
    'X-CSRF-TOKEN': csrfToken,
    'X-Requested-With': 'XMLHttpRequest',
    'Accept': 'application/json'
},

            body: formData
        });

        const data = await response.json();

        if (data.success) {
            closeModal(categoryModal);

            const newCategory = {
                ...data.category,
                icon: icon,
                color: color,
            };

            if (id && id !== "") {
                const index = categories.findIndex(c => c.id == id);
                if (index !== -1) categories[index] = newCategory;
            } else {
                categories.push(newCategory);
            }

            renderCategories();
            updateStatistics();
        } else {
            alert('⚠️ Gagal menyimpan kategori!');
        }
    } catch (err) {
        console.error('❌ Error:', err);
        alert('Terjadi kesalahan saat menyimpan kategori.');
    }
});

    // 🔄 Inisialisasi
    loadCategories();
    console.log('✅ Category Management loaded');
});
</script>

@endsection