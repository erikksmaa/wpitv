# CLAUDE.md

Instruksi untuk Claude Code pada repository WPiTV. Aturan utama ada di AGENTS.md dan berlaku penuh; berkas ini hanya memuatnya.

@AGENTS.md

## Ringkas untuk sesi Claude Code

- Jawab dan tulis UI dalam bahasa Indonesia; ikuti [docs/UI_TERMINOLOGY.md](docs/UI_TERMINOLOGY.md).
- Mulai dari bagian "Ringkasan terkini" di [docs/DEVELOPMENT_STATUS.md](docs/DEVELOPMENT_STATUS.md), lalu [docs/ROADMAP.md](docs/ROADMAP.md).
- Lingkungan: Windows + Laragon, PHP 8.4, Laravel 12, Livewire 4, MySQL 8. Perintah umum: `php artisan serve`, `npm run dev`, `npm run build`, `php artisan view:cache`, `php -l <file>`, `vendor/bin/pint <file>`.
- Database lokal adalah data asli, bukan database tes: jangan jalankan migrate:fresh/refresh, db:wipe, seeder, atau SQL tulis tanpa izin eksplisit.
- Jangan commit, push, atau deploy kecuali diminta; jangan pernah memasukkan `.env*` atau data pribadi.
- Setelah selesai, perbarui DEVELOPMENT_STATUS (label implemented/tested/pending/ready for use) untuk modul yang disentuh.
