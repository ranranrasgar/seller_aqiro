<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Pages\Dashboard;
use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Filament\Http\Middleware\Authenticate;
use Filament\Navigation\NavigationBuilder;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use App\Filament\Resources\AbsensiResource\Widgets\GrafikAbsensi;
use App\Filament\Resources\PengaduanResource\Widgets\GrafikPengaduan;
use App\Filament\Resources\AbsensiResource\Widgets\GrafikAbsensiHarian;
use App\Filament\Resources\PengaduanResource\Widgets\GrafikPengaduanPerKantor;

// Import class halaman otentikasi/profil yang diperlukan
use Filament\Pages\Auth\Register;        // Untuk pendaftaran user baru
use Filament\Pages\Auth\EditProfile;      // Untuk update profil (nama, email, password)


// Menu Side Bar
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use App\Filament\Resources\{
    AbsensiResource,
    KaryawanResource,
    PenggajianResource,
    PendidikanResource,
    StatusPernikahanResource,
    PengaduanJenisResource,
    SlipGajiResource,
    UserResource,
    RoleResource,
    PermissionResource,
    RekapKehadiranResource
};

// use Filament\Pages\Auth\EmailVerification; // Untuk verifikasi email
// use Filament\Pages\Auth\PasswordReset; // Tidak perlu diimpor/dipanggil langsung, sudah otomatis dengan login()
// use Filament\Pages\Auth\RequestPasswordReset; // Tidak perlu diimpor/dipanggil langsung, sudah otomatis dengan login()

class AdminPanelProvider extends PanelProvider
{

    // public function boot(): void
    // {
    //     Event::listen(Verified::class, function (Verified $event) {
    //         Auth::logout(); // Logout user setelah verifikasi
    //         session()->flash('status', 'Email berhasil diverifikasi. Silakan login.');

    //         // Gunakan redirect response eksplisit
    //         abort(response()->redirectTo('/login'));
    //     });
    // }

    public function panel(Panel $panel): Panel
    {
        // \URL::forceScheme('https');
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            // ->auth(fn() => auth()->check() && auth()->user()->can('access_admin_panel'))
            ->authMiddleware([
                Authenticate::class,
                // 'verified', // Pastikan user sudah verifikasi email jika menggunakan email verification
            ])
            ->login()
            // ->homeUrl('/admin') // ✅ Redirect setelah login

            // })
            ->navigation(function (NavigationBuilder $builder) {
                return $builder->groups([
                    NavigationGroup::make('Dashboard')
                        ->items([
                            NavigationItem::make('Dashboard')
                                ->visible(fn() => Filament::auth()->user()?->can('access_admin_panel'))
                                ->url(fn() => route('filament.admin.pages.dashboard'))
                                ->icon('heroicon-o-home'),

                            NavigationItem::make('Pelaporan')
                                ->visible(fn() => Filament::auth()->user()?->can('view_pengaduan'))
                                ->slug('data-pelaporan')
                                ->url(fn() => route('filament.admin.resources.data-pelaporan.index'))
                                ->icon('heroicon-o-video-camera-slash'),
                        ]),

                    NavigationGroup::make('Kepegawaian')
                        ->items([
                            NavigationItem::make('Data Karyawan')
                                ->url(fn() => route('filament.admin.resources.karyawans.index'))
                                ->visible(fn() => Filament::auth()->user()?->can('view_karyawan'))
                                ->icon('heroicon-o-users'),

                            NavigationItem::make('Absensi')
                                ->visible(fn() => Filament::auth()->user()?->can('view_absensi'))
                                ->url(fn() => route('filament.admin.resources.absensis.index'))
                                ->icon('heroicon-o-clock'),

                            NavigationItem::make('Penggajian')
                                ->visible(fn() => Filament::auth()->user()?->can('view_penggajian'))
                                ->url(fn() => route('filament.admin.resources.penggajians.index'))
                                ->icon('heroicon-o-currency-dollar'),

                            NavigationItem::make('Slip Gaji')
                                ->visible(fn() => Filament::auth()->user()?->can('view_slip::gaji'))
                                ->url(fn() => route('filament.admin.resources.slip-gajis.index'))
                                ->icon('heroicon-o-document-text'),
                            NavigationItem::make('Rekap Kehadiran')
                                ->visible(fn() => Filament::auth()->user()?->can('view_rekap::kehadiran'))
                                ->url(fn() => route('filament.admin.resources.rekap-kehadirans.index'))
                                ->icon('heroicon-o-chart-bar'),
                        ]),

                    // NavigationGroup::make('Laporan')
                    //     ->items([
                    //         NavigationItem::make('Rekap Kehadiran')
                    //             ->url(fn() => route('filament.admin.resources.rekap-kehadirans.index'))
                    //             ->icon('heroicon-o-chart-bar'),
                    //     ]),


                    NavigationGroup::make('Master Data')
                        ->items([
                            NavigationItem::make('Jenis Pengaduan')
                                ->visible(fn() => Filament::auth()->user()?->can('view_pengaduan::jenis'))
                                ->url(fn() => route('filament.admin.resources.pengaduan-jenis.index'))
                                ->icon('heroicon-o-clipboard-document-list'),
                            NavigationItem::make('Pendidikan')
                                ->visible(fn() => Filament::auth()->user()?->can('view_pendidikan'))
                                ->url(fn() => route('filament.admin.resources.pendidikans.index'))
                                ->icon('heroicon-o-academic-cap'),
                            NavigationItem::make('Jabatan')
                                ->visible(fn() => Filament::auth()->user()?->can('view_jabatan'))
                                ->url(fn() => route('filament.admin.resources.jabatans.index'))
                                ->icon('heroicon-o-clipboard-document-list'),
                            NavigationItem::make('Under')
                                ->visible(fn() => Filament::auth()->user()?->can('view_kantor'))
                                ->url(fn() => route('filament.admin.resources.kantors.index'))
                                ->icon('heroicon-o-clipboard-document-list'),
                            NavigationItem::make('Status Pernikahan')
                                ->visible(fn() => Filament::auth()->user()?->can('view_status::pernikahan'))
                                ->url(fn() => route('filament.admin.resources.status-pernikahans.index'))
                                ->icon('heroicon-o-heart'),


                        ]),
                    NavigationGroup::make('User Management')
                        ->items([
                            NavigationItem::make('Users')
                                ->visible(fn() => Filament::auth()->user()?->can('view_user'))
                                ->url(fn() => route('filament.admin.resources.users.index'))
                                ->icon('heroicon-o-user-circle'),

                            NavigationItem::make('Roles')
                                ->visible(fn() => Filament::auth()->user()?->can('view_role'))
                                ->url(fn() => route('filament.admin.resources.roles.index'))
                                ->icon('heroicon-o-key'),

                            // NavigationItem::make('Permissions')
                            //     ->url(fn() => route('filament.admin.resources.permissions.index'))
                            //     ->icon('heroicon-o-lock-closed'),

                        ]),
                ]);
            })
            // ->emailVerification() // Mengaktifkan verifikasi email setelah pendaftaran.
            // User yang baru daftar perlu verifikasi email.
            // Model User harus mengimplementasikan MustVerifyEmail.
            // URL: /admin/email-verification
            // ->middleware(['web'])  // ⬅️ Tambahkan di sini

            // ===========================================
            // AKTIVASI SEMUA FITUR TERKAIT PENGGUNA DI SINI
            // ===========================================

            // ->registration(Register::class) // Mengaktifkan halaman pendaftaran user baru.
            // URL: /admin/register

            ->passwordReset() // Secara eksplisit mengaktifkan alur password reset.
            // Walaupun login() umumnya sudah menyertakan, ini bisa untuk memastikan.
            // URL: /admin/password/reset (request) dan /admin/password/reset/{token} (set new)

            ->profile(EditProfile::class) // Mengaktifkan halaman edit profil user (nama, email, password)
            // Ini akan diakses melalui Account Widget di dashboard.
            // URL: /admin/profile

            // Catatan: updateProfileInformation(), updatePassword(), dll. adalah
            // metode di dalam class EditProfile itu sendiri, bukan di Panel.

            // twoFactorAuthentication() memerlukan instalasi paket 'filament/filament-2fa'
            // Jika Anda ingin 2FA, jalankan: composer require filament/filament-2fa
            //->twoFactorAuthentication()


            // ... konfigurasi yang sudah ada
            // Hapus atau komentari ->viteTheme() jika ada
            // ->viteTheme('resources/css/app.css')

            // Tambahkan baris ini untuk memuat CSS kustom Anda

            ->assets([
                Css::make('custom-styles', asset('css/custom-filament-styles.css')),
            ])

            // Atau jika Anda ingin memuat setelah gaya Filament default (untuk memastikan override):
            // ->discoverStyles(
            //     in: public_path('css'), // Direktori tempat CSS kustom Anda berada
            //     for: 'custom-filament-styles.css', // Nama file spesifik
            // )

            // ... konfigurasi lainnya
            // Atau nilai '18rem', '16rem', 'sm', 'md', 'lg' sesuai Tailwind
            //->sidebarFullyCollapsible(true) // Opsional: membuat sidebar bisa ditutup sepenuhnya
            ->brandName('Admin Panel ' . config('app.name')) // Contoh lain
            ->brandLogo(asset('images/logo.png')) // Contoh lain
            ->brandLogoHeight('50px')

            ->sidebarWidth('18rem')
            ->collapsedSidebarWidth('9rem')

            ->favicon(asset('favicon.ico'))

            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->widgets([
                //  Widgets\AccountWidget::make()->columnSpan('full'),

                // Widgets\FilamentInfoWidget::class,
                GrafikAbsensi::class,
                GrafikPengaduan::class,
                GrafikPengaduanPerKantor::class,
                GrafikAbsensiHarian::class,


            ])
            ->pages([
                // Pages\Dashboard::class,
                Dashboard::class, // Pastikan ini sesuai dengan namespace halaman dashboard Anda
                // Pages\Auth\Login::class, // Halaman login
                // Pages\Auth\Register::class, // Halaman pendaftaran (jika diaktifkan)
                // Pages\Auth\EditProfile::class, // Halaman edit profil
                // Pages\Auth\EmailVerification::class, // Jika verifikasi email diaktifkan
                // Pages\Auth\PasswordReset::class, // Tidak perlu diimpor langsung, sudah otomatis dengan login()
                // Pages\Auth\RequestPasswordReset::class, // Tidak perlu diimpor langsung, sudah otomatis dengan login()
            ])

            // ->homeUrl(fn() => \App\Filament\Pages\Dashboard::getUrl())

            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')


            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ]);
        // ⬅️ PENTING: Ini wajib ada untuk login Filament;
        // ->canAccess(fn() => true);
    }
}
