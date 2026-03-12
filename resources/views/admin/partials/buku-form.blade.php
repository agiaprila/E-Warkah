<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Unit Pinjaman</label>
        <input type="text" name="unit_pinjaman" required placeholder="Contoh: Kantor Pertanahan Morowali"
               class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
               style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
               onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Nama Peminjam</label>
        <input type="text" name="nama_peminjam" required placeholder="Nama lengkap peminjam"
               class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
               style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
               onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Nomor Hak</label>
        <input type="text" name="nomor_hak" required placeholder="Contoh: 001/Desa/2024"
               class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
               style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
               onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Desa</label>
        <input type="text" name="desa" required placeholder="Nama desa"
               class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
               style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
               onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Kecamatan</label>
        <input type="text" name="kecamatan" required placeholder="Nama kecamatan"
               class="w-full px-4 py-2.5 rounded-xl text-sm text-white placeholder-white/25 focus:outline-none"
               style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
               onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Tanggal Peminjaman</label>
        <input type="date" name="tanggal_peminjaman" required
               class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
               style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);color-scheme:dark;"
               onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
    </div>
    <div>
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Tanggal Pengembalian
            <span style="color:rgba(255,255,255,0.25);">(opsional)</span>
        </label>
        <input type="date" name="tanggal_pengembalian"
               class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
               style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);color-scheme:dark;"
               onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
    </div>
    <div class="sm:col-span-2">
        <label class="block text-xs font-medium uppercase tracking-widest mb-2"
               style="color:rgba(255,255,255,0.45);">Status</label>
        <select name="status" required
                class="w-full px-4 py-2.5 rounded-xl text-sm text-white focus:outline-none"
                style="background:rgba(255,255,255,0.07);border:1px solid rgba(201,168,76,0.18);"
                onfocus="this.style.borderColor='#c9a84c'" onblur="this.style.borderColor='rgba(201,168,76,0.18)'">
            <option value="dipinjam" style="background:#0d2340;">Dipinjam</option>
            <option value="kembali"  style="background:#0d2340;">Kembali</option>
        </select>
    </div>
</div>