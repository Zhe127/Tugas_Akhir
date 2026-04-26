@extends('layouts.admin')

@section('title', 'Kelola Menu - Admin Angkringan SK')
@section('page-title', 'Kelola Menu')

@section('content')
<div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <h2 class="text-xl font-bold text-slate-800">Daftar Menu</h2>
    <div class="flex gap-3 w-full sm:w-auto">
        <button class="flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/20 transition-all w-full sm:w-auto" onclick="document.getElementById('menuForm').classList.toggle('hidden')">
            <i data-lucide="plus" class="w-5 h-5"></i> Tambah Menu Baru
        </button>
    </div>
</div>

@if(session('success'))
<div class="p-4 mb-8 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl font-medium flex items-center gap-3">
    <i data-lucide="check-circle" class="w-5 h-5"></i> {{ session('success') }}
</div>
@endif

<!-- Add Menu Form -->
<div id="menuForm" class="hidden bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200 mb-8 transform transition-all origin-top">
    <h3 class="text-xl font-bold text-slate-800 mb-6">Tambah Menu Baru</h3>
    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Nama Menu</label>
                <input type="text" name="name" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Kategori</label>
                <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition outline-none bg-white" required>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Harga (Rp)</label>
                <input type="number" step="0.01" name="price" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Upload Gambar</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition outline-none bg-white file:cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer text-slate-600">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-600 mb-2">Deskripsi</label>
                <textarea name="description" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition outline-none" rows="3" required></textarea>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="button" class="px-6 py-2.5 text-slate-600 font-medium hover:bg-slate-100 rounded-xl transition" onclick="document.getElementById('menuForm').classList.add('hidden')">Batal</button>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-xl hover:bg-blue-700 shadow-md shadow-blue-500/20 transition">Simpan Menu</button>
        </div>
    </form>
</div>

<!-- Edit Menu Form -->
<div id="editMenuForm" class="hidden bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200 mb-8 border-t-4 border-t-amber-400">
    <h3 class="text-xl font-bold text-slate-800 mb-6">Edit Menu</h3>
    <form id="editFormElement" action="" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Nama Menu</label>
                <input type="text" name="name" id="edit_name" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Kategori</label>
                <select name="category" id="edit_category" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition outline-none bg-white" required>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Harga (Rp)</label>
                <input type="number" step="0.01" name="price" id="edit_price" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">Upload Gambar Baru</label>
                <input type="file" name="image" id="edit_image" accept="image/*" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition outline-none bg-white file:cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer text-slate-600">
                <p class="text-xs text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-600 mb-2">Deskripsi</label>
                <textarea name="description" id="edit_description" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition outline-none" rows="3" required></textarea>
            </div>
        </div>
        <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
            <button type="button" class="px-6 py-2.5 text-slate-600 font-medium hover:bg-slate-100 rounded-xl transition" onclick="document.getElementById('editMenuForm').classList.add('hidden')">Batal</button>
            <button type="submit" class="px-6 py-2.5 bg-amber-500 text-white font-medium rounded-xl hover:bg-amber-600 shadow-md shadow-amber-500/20 transition">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    function openEditMenu(id, name, category, price, image, description) {
        document.getElementById('editFormElement').action = '/admin/menus/' + id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_category').value = category;
        document.getElementById('edit_price').value = price;
        document.getElementById('edit_image').value = ''; // Reset file input
        document.getElementById('edit_description').value = description;
        
        document.getElementById('menuForm').classList.add('hidden');
        document.getElementById('editMenuForm').classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
</script>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach($menus as $menu)
    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col">
        <div class="h-52 relative overflow-hidden">
            <span class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[11px] uppercase tracking-wider font-bold text-blue-600 shadow-[0_2px_10px_rgba(37,99,235,0.1)] border border-slate-100 z-10">{{ ucfirst($menu->category) }}</span>
            <img src="{{ $menu->image ?? '/images/nasi_goreng.png' }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>
        <div class="p-6 flex flex-col flex-1 border-t border-slate-100">
            <h3 class="text-xl font-bold text-slate-800 mb-2">{{ $menu->name }}</h3>
            <p class="text-slate-500 text-sm mb-4 line-clamp-2 h-[40px]">{{ $menu->description }}</p>
            <div class="font-extrabold text-2xl text-blue-600 mb-6 mt-auto">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
            <div class="flex gap-3 pt-4 border-t border-slate-100">
                <button class="flex-1 flex items-center justify-center gap-2 py-2.5 border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 hover:border-slate-300 font-medium transition active:scale-95" 
                        onclick="openEditMenu({{ $menu->id }}, '{{ addslashes($menu->name) }}', '{{ ucfirst($menu->category) }}', {{ $menu->price }}, '{{ addslashes($menu->image ?? '') }}', '{{ addslashes($menu->description) }}')">
                    <i data-lucide="edit-2" class="w-4 h-4 text-slate-500"></i> Edit
                </button>
                <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="flex-1 flex" onsubmit="return confirm('Hapus menu ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex-1 flex items-center justify-center gap-2 py-2.5 border border-red-100 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 hover:border-red-200 font-medium transition active:scale-95">
                        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
