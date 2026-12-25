<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Password;

class AccountSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationLabel = 'Pengaturan Akun';

    protected static ?string $title = 'Pengaturan Akun & Profil';

    protected static ?string $navigationGroup = 'Konfigurasi & Pengguna';

    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.pages.account-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->check();
    }

    public function mount(): void
    {
        $user = auth()->user();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Profil Pengguna')
                    ->description('Perbarui nama lengkap, alamat email login, dan foto profil Anda.')
                    ->icon('heroicon-o-identification')
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'md' => 2,
                        ])->schema([
                            TextInput::make('name')
                                ->label('Nama Lengkap')
                                ->prefixIcon('heroicon-m-user')
                                ->required()
                                ->maxLength(255)
                                ->placeholder('Masukkan nama lengkap Anda'),

                            TextInput::make('email')
                                ->label('Alamat Email Login')
                                ->prefixIcon('heroicon-m-envelope')
                                ->email()
                                ->required()
                                ->maxLength(255)
                                ->unique(table: 'users', column: 'email', ignorable: auth()->user())
                                ->helperText('Email ini digunakan untuk masuk ke panel admin.')
                                ->placeholder('nama@sekolah.sch.id'),
                        ]),

                        Grid::make([
                            'default' => 1,
                            'md' => 2,
                        ])->schema([
                            FileUpload::make('avatar')
                                ->label('Foto Profil (Avatar)')
                                ->image()
                                ->avatar()
                                ->disk('public')
                                ->directory('avatars')
                                ->maxSize(2048)
                                ->helperText('Format: PNG, JPG, atau WEBP. Maksimal 2MB.'),

                            Placeholder::make('roles_badge')
                                ->label('Hak Akses / Peran Akun')
                                ->content(function () {
                                    $user = auth()->user();
                                    $roles = $user ? $user->roles->pluck('name')->toArray() : [];
                                    $badges = '';

                                    foreach ($roles as $role) {
                                        $color = match ($role) {
                                            'Super Admin' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200 border-rose-300 dark:border-rose-700',
                                            'Admin PPDB' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200 border-amber-300 dark:border-amber-700',
                                            'Admin Web' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200 border-emerald-300 dark:border-emerald-700',
                                            default => 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-200 border-blue-300 dark:border-blue-700',
                                        };
                                        $badges .= '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border ' . $color . '">' . e($role) . '</span> ';
                                    }

                                    return new HtmlString(
                                        '<div class="space-y-2">' .
                                            '<div class="flex flex-wrap gap-1.5">' . ($badges ?: '<span class="text-xs text-gray-500">Pengguna</span>') . '</div>' .
                                            '<p class="text-xs text-gray-500 dark:text-gray-400">Terdaftar sejak: ' . ($user && $user->created_at ? $user->created_at->format('d M Y, H:i') : '-') . ' WIB</p>' .
                                        '</div>'
                                    );
                                }),
                        ]),
                    ]),

                Section::make('Keamanan & Ganti Kata Sandi')
                    ->description('Kosongkan bagian ini jika Anda tidak ingin mengubah kata sandi login Anda.')
                    ->icon('heroicon-o-shield-check')
                    ->collapsible()
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Kata Sandi Saat Ini')
                            ->prefixIcon('heroicon-m-lock-closed')
                            ->password()
                            ->revealable()
                            ->helperText('Wajib diisi jika Anda hendak menentukan kata sandi baru demi keamanan.')
                            ->placeholder('Masukkan kata sandi saat ini'),

                        Grid::make([
                            'default' => 1,
                            'md' => 2,
                        ])->schema([
                            TextInput::make('password')
                                ->label('Kata Sandi Baru')
                                ->prefixIcon('heroicon-m-key')
                                ->password()
                                ->revealable()
                                ->rule(Password::default()->min(8))
                                ->helperText('Minimal 8 karakter.')
                                ->placeholder('Kata sandi baru'),

                            TextInput::make('password_confirmation')
                                ->label('Ulangi Kata Sandi Baru')
                                ->prefixIcon('heroicon-m-check')
                                ->password()
                                ->revealable()
                                ->same('password')
                                ->helperText('Ketik ulang kata sandi baru untuk memastikan kecocokan.')
                                ->placeholder('Ulangi kata sandi baru'),
                        ]),
                    ]),
            ])
            ->statePath('data')
            ->model(auth()->user());
    }

    public function save(): void
    {
        $data = $this->form->getState();
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // If new password is provided, verify current password
        if (filled($data['password'] ?? null)) {
            if (blank($data['current_password'] ?? null)) {
                Notification::make()
                    ->danger()
                    ->title('Kata Sandi Saat Ini Diperlukan')
                    ->body('Silakan masukkan kata sandi Anda saat ini untuk mengonfirmasi perubahan kata sandi.')
                    ->send();
                return;
            }

            if (!Hash::check($data['current_password'], $user->password)) {
                Notification::make()
                    ->danger()
                    ->title('Kata Sandi Saat Ini Salah')
                    ->body('Kata sandi saat ini yang Anda masukkan tidak sesuai dengan catatan sistem.')
                    ->send();
                return;
            }

            if (($data['password'] ?? '') !== ($data['password_confirmation'] ?? '')) {
                Notification::make()
                    ->danger()
                    ->title('Konfirmasi Kata Sandi Tidak Cocok')
                    ->body('Kata sandi baru dan konfirmasi kata sandi tidak sama.')
                    ->send();
                return;
            }

            $user->password = Hash::make($data['password']);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (array_key_exists('avatar', $data)) {
            $user->avatar = $data['avatar'];
        }
        $user->save();

        // Clear password fields from state
        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'current_password' => null,
            'password' => null,
            'password_confirmation' => null,
        ]);

        Notification::make()
            ->success()
            ->title('Pengaturan Akun Berhasil Disimpan')
            ->body('Profil dan informasi akun Anda telah berhasil diperbarui.')
            ->send();
    }
}

