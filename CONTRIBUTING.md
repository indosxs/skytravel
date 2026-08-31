# Panduan Kontribusi (Contributing Guide)

Pertama-tama, terima kasih telah meluangkan waktu Anda untuk berkontribusi pada sistem pemesanan tiket penerbangan ini! Semua bentuk kontribusi baik itu usulan perbaikan (*bug report*), fitur baru, ataupun hanya refactoring dokumentasi—sangat kami nantikan.

Ikuti petunjuk/standar berikut sebelum Anda melakukan _Pull Request_ (PR).

---

## 🌳 Branching & Commit Standards

Repositori ini menerapkan kaidah penamaan *Branching* dan *Committing* global pada industri (Git Flow + Conventional Commits).

### 1. Standar Penamaan Branch
Setiap kontribusi harus dibuat pada Branch baru menginduk dari `main`.
- Untuk fitur baru: `feature/nama-fitur-singkat`
  **(Contoh: `feature/seat-selection-ui`)**
- Untuk perbaikan error: `bugfix/issue-krusial`
  **(Contoh: `bugfix/pdf-download-error`)**

### 2. Standar Commit Messages (Conventional Commits)
Gunakan tag awalan di setiap pesan commit yang terbuat:
- `feat:` Sebuah fitur baru ditambahkan
- `fix:` Penambalan atas kesalahan logic / program bug
- `docs:` Perubahan atau memodifikasi file panduan (`README.md`, dll)
- `refactor:` Restruktur kode program tanpa merubah fungsinya (e.g. *Clean Code*)
- `chore:` Perbaruan internal, dependency / configurasi

**Format & Contoh:**
`feat: implement dompdf auto download in reservation`

---

## 🛠️ Dual-Workflow PR Guide

### Metode CLI (Terminal)
1. Lakukan Forking pada repositori ini ke dalam akun Anda.
2. Buat branch fitur baru: `git checkout -b feature/nama-fitur`
3. Lakukan segala modifikasi / programming pada file-file sistem.
4. Lakukan staning perubahan: `git add .`
5. Beri Commit Message sesuai standar: `git commit -m "feat: tambah middleware verifikasi"`
6. Dorong (Push) perubahan ke Github: `git push origin feature/nama-fitur`
7. Buka halaman GitHub sistem, tab Pull Request > New Pull Request.

### Metode GUI (VS Code / GitHub Desktop)
1. Hubungkan akun VS Code Anda dengan Github. Fork repositori, dan Clone.
2. Melalui pojok kiri bawah (*Source Control UI*), buat cabang `Branch` baru.
3. Setelah kodingan selesai anda jalankan dan rasa pas. Navigasi kembali ke *Source Control Sidebar*. Ketikan pesan Commit (e.g `refactor: user interface` pada kolom pesan, dan Klik *Commit & Push*).
4. Github Desktop/VS CODE akan langsung memberikan notifikasi Button "Create Pull Request", Anda bisa langsung men-submitnya secara otomatis dari *tools* Anda tanpa menggunakan browser.

---

## ✅ Pre-PR Checklist
Syarat wajib yang harus Anda ceklis pada Pull Request sebelum di validasi dan dimerger oleh tim maintainer:
- [ ] Baris program bebas *Error* / Fatal Exceptions di ekosistem Local.
- [ ] Pemberian komentar terstruktur (_DocBlocks / Inline_) dilampirkan bagi logat logika kode yang rumit atau fungsional API utama.
- [ ] Memastikan tidak ada File _.env_ yang ikut terkena *Push*, melainkan update parameter bariu ke file `.env.example` jika di butuhkan. 
- [ ] File _Database Migration_ bisa dijalanan dari kosongan `php artisan migrate:fresh` tanpa cacat relasi ForeignKey.
