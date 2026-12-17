<?php

namespace App\Support;

use App\Models\Coverage;
use App\Models\LiveStream;
use App\Models\News;
use App\Models\Program;
use App\Models\Role;
use App\Models\TVClubGeneration;
use App\Models\TVClubGroup;
use App\Models\TVClubMember;
use App\Models\User;
use App\Models\Video;
use App\Models\WpitvAgenda;
use App\Models\WpitvOrganizationPosition;
use Illuminate\Support\Facades\Gate;

class AdminNavigation
{
    public function sections(User $user): array
    {
        Gate::forUser($user)->authorize('access-admin');
        $items = [
            'live_streams' => ['Live Streaming', 'admin.live-streams', LiveStream::class, 'bi-broadcast'],
            'programs' => ['Program', 'admin.programs', Program::class, 'bi-collection-play-fill'],
            'videos' => ['Tayangan', 'admin.videos', Video::class, 'bi-camera-video-fill'],
            'news' => ['Berita', 'admin.news', News::class, 'bi-newspaper'],
            'generations' => ['Generasi & Struktur Organisasi', 'admin.tvclub.generations', TVClubGeneration::class, 'bi-people-fill'],
            'members' => ['Kru / Anggota', 'admin.tvclub.members', TVClubMember::class, 'bi-people-fill'],
            'groups' => ['Kelompok Produksi', 'admin.tvclub.groups', TVClubGroup::class, 'bi-camera-reels-fill'],
            'coverage' => ['Peliputan Acara', 'admin.peliputan', Coverage::class, 'bi-camera-reels-fill'],
            'agenda' => ['Agenda WPiTV', 'admin.agenda', WpitvAgenda::class, 'bi-calendar2-week-fill'],
            'organization' => ['Organisasi WPiTV', 'admin.organization', WpitvOrganizationPosition::class, 'bi-diagram-3-fill'],
            'users' => ['Pengguna', 'admin.users', User::class, 'bi-person-gear'],
            'roles' => ['Peran', 'admin.roles', Role::class, 'bi-shield-lock-fill'],
        ];
        // Menu yang dijaga Gate: label, route lengkap, pola aktif, ability, ikon.
        $gated = [
            'social_accounts' => ['Akun Media Sosial', 'admin.social.accounts', 'admin.social.accounts', 'social.view', 'bi-share'],
            'social_posts' => ['Publikasi Konten', 'admin.social.posts', 'admin.social.posts', 'social.view', 'bi-share'],
            'social_reports' => ['Laporan Bulanan', 'admin.social.reports', 'admin.social.reports', 'social.view', 'bi-share'],
            'equipment_loans' => ['Peminjaman Peralatan', 'admin.equipment-loans.index', 'admin.equipment-loans.*', 'equipment.loan.view', 'bi-arrow-left-right'],
            'inventory_equipment' => ['Peralatan', 'admin.inventory.equipment', 'admin.inventory.equipment', 'equipment.inventory.view', 'bi-box-seam'],
            'inventory_categories' => ['Kategori', 'admin.inventory.categories', 'admin.inventory.categories', 'equipment.inventory.view', 'bi-box-seam'],
            'inventory_activity' => ['Riwayat Aktivitas', 'admin.inventory.activity', 'admin.inventory.activity', 'equipment.audit.view', 'bi-box-seam'],
            'equipment_reports' => ['Laporan Peralatan', 'admin.equipment-reports.index', 'admin.equipment-reports.*', 'equipment.report.view', 'bi-file-earmark-bar-graph'],
            'visitor_statistics' => ['Statistik Pengunjung', 'admin.visitor-statistics.index', 'admin.visitor-statistics.*', 'view-visitor-statistics', 'bi-bar-chart-fill'],
            'settings' => ['Pengaturan Website', 'admin.settings.index', 'admin.settings.*', 'manage-website-settings', 'bi-gear'],
        ];
        $social = ['social_accounts', 'social_posts', 'social_reports'];
        $equipment = [
            ['Peralatan', null, ['equipment_loans']],
            ['Peralatan', 'Inventaris', ['inventory_equipment', 'inventory_categories', 'inventory_activity']],
            ['Peralatan', null, ['equipment_reports']],
        ];
        $team = [
            ['Tim & Organisasi', 'Portal TV Club', ['generations', 'members', 'groups']],
            ['Tim & Organisasi', null, ['organization']],
        ];
        // Urutan: pekerjaan harian peran, sumber daya pendukung, lalu administrasi.
        // Entri berurutan dengan judul sama tampil sebagai satu grup.
        $groups = match ($user->role->name) {
            User::ROLE_SUPER_ADMIN => [
                ['Operasional', null, ['coverage', 'agenda', 'live_streams']],
                ['Konten & Publikasi', 'Media & Artikel', ['programs', 'videos', 'news']],
                ['Konten & Publikasi', 'Media Sosial', $social],
                ...$equipment,
                ...$team,
                ['Administrasi', null, ['visitor_statistics']],
                ['Administrasi', 'Kontrol Akses', ['users', 'roles']],
                ['Administrasi', null, ['settings']],
            ],
            User::ROLE_PRODUCTION => [
                ['Operasional', null, ['coverage', 'agenda', 'live_streams']],
                ['Konten & Publikasi', 'Media & Produksi', ['programs', 'videos']],
                ['Konten & Publikasi', 'Media Sosial', $social],
                ...$equipment,
                ...$team,
            ],
            User::ROLE_NEWS => [
                ['Editorial', 'Berita & Tayangan', ['news', 'videos']],
                ['Editorial', 'Media Sosial', $social],
            ],
            User::ROLE_TVCLUB => [
                ['Program Acara', null, ['programs', 'videos']],
                ['TV Club', 'Portal TV Club', ['generations', 'members', 'groups']],
                ['Publikasi', 'Media Sosial', $social],
            ],
        };

        $sections = [];
        foreach ($groups as [$title, $parent, $keys]) {
            $links = [];
            foreach ($keys as $key) {
                if (isset($gated[$key])) {
                    [$label, $route, $pattern, $ability, $icon] = $gated[$key];
                    if (Gate::forUser($user)->allows($ability)) {
                        $links[] = compact('label', 'route', 'pattern', 'icon');
                    }

                    continue;
                }
                [$label, $route, $model, $icon] = $items[$key];
                $ability = $items[$key][4] ?? 'viewAny';
                if (! Gate::forUser($user)->allows($ability, $model)) {
                    continue;
                }
                $links[] = [
                    'label' => $label, 'route' => $route.'.index', 'pattern' => $route.'.*', 'icon' => $icon,
                ];
            }
            if ($links !== []) {
                $sections[] = ['title' => $title, 'parent' => $parent, 'links' => $links];
            }
        }

        return $sections;
    }
}
