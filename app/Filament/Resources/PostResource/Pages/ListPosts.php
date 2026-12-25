<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use App\Models\SuratPengaturan;
use App\Services\SuratAiAssistant;
use Filament\Actions;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\HtmlString;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('pengaturan_ai')
                ->label('Pengaturan AI')
                ->icon('heroicon-o-cpu-chip')
                ->color('gray')
                ->visible(fn () => PostResource::canAccess())
                ->modalHeading('Pengaturan Asisten AI Sekolah')
                ->modalDescription('Pengaturan ini terhubung langsung dengan menu /surat sehingga API Key cukup diatur sekali untuk Persuratan & Berita.')
                ->modalSubmitActionLabel('Simpan Pengaturan AI')
                ->fillForm(function (): array {
                    $cfg = SuratPengaturan::current()->toSafeArray();

                    return [
                        'ai_provider' => $cfg['ai_provider'],
                        'ai_model' => $cfg['ai_model'],
                        'ai_base_url' => $cfg['ai_base_url'],
                        'ai_api_key' => '',
                        'clear_ai_api_key' => false,
                        'uji_koneksi' => true,
                    ];
                })
                ->form([
                    Placeholder::make('ai_status')
                        ->label('Status API Key Saat Ini')
                        ->content(function (): HtmlString {
                            $safe = SuratPengaturan::current()->toSafeArray();
                            if ($safe['ai_configured']) {
                                $sumber = $safe['ai_source'] === 'env' ? 'File .env' : 'Database Terenkripsi';
                                return new HtmlString('<span class="text-xs font-semibold text-emerald-600">Aktif (' . e($sumber) . ': ' . e($safe['ai_api_key_masked']) . ')</span>');
                            }

                            return new HtmlString('<span class="text-xs font-semibold text-amber-600">Belum diatur — masukkan API Key Gemini atau OpenAI-Compatible di bawah ini.</span>');
                        }),
                    Grid::make(2)->schema([
                        Select::make('ai_provider')
                            ->label('Provider AI')
                            ->options([
                                'gemini' => 'Google Gemini (Teks & Foto Kegiatan)',
                                'openai_compatible' => 'OpenAI-Compatible (GPT / Groq / OpenRouter)',
                            ])
                            ->required(),
                        TextInput::make('ai_model')
                            ->label('Nama Model AI')
                            ->placeholder('gemini-2.5-flash')
                            ->maxLength(120),
                    ]),
                    TextInput::make('ai_base_url')
                        ->label('Custom Endpoint / Base URL (Opsional)')
                        ->placeholder('Kosongkan untuk default, atau misal https://api.groq.com/openai/v1')
                        ->maxLength(255),
                    TextInput::make('ai_api_key')
                        ->label('API Key AI Baru (Kosongkan bila tidak ingin mengubah key tersimpan)')
                        ->password()
                        ->revealable()
                        ->placeholder('AIza... atau sk-...')
                        ->maxLength(500),
                    Grid::make(2)->schema([
                        Toggle::make('uji_koneksi')
                            ->label('Uji koneksi ke AI saat menyimpan')
                            ->default(true),
                        Toggle::make('clear_ai_api_key')
                            ->label('Hapus API Key tersimpan')
                            ->visible(fn () => SuratPengaturan::current()->aiKeySource() === 'database')
                            ->default(false),
                    ]),
                ])
                ->action(function (array $data): void {
                    $pengaturan = SuratPengaturan::current();
                    $provider = in_array($data['ai_provider'] ?? '', ['gemini', 'openai_compatible'], true)
                        ? $data['ai_provider']
                        : 'gemini';
                    $rawModel = trim((string) ($data['ai_model'] ?? ''));
                    $model = $rawModel !== ''
                        ? $rawModel
                        : ($provider === 'gemini' ? SuratAiAssistant::DEFAULT_GEMINI_MODEL : SuratAiAssistant::DEFAULT_OPENAI_MODEL);

                    $update = [
                        'ai_provider' => $provider,
                        'ai_model' => $model,
                        'ai_base_url' => trim((string) ($data['ai_base_url'] ?? '')) ?: null,
                    ];

                    $newKey = trim((string) ($data['ai_api_key'] ?? ''));
                    if (!empty($data['clear_ai_api_key'])) {
                        $update['ai_api_key'] = null;
                    } elseif ($newKey !== '') {
                        $update['ai_api_key'] = $newKey;
                    }

                    $pengaturan->update($update);
                    $pengaturan->refresh();

                    if (!empty($data['uji_koneksi']) && empty($data['clear_ai_api_key'])) {
                        try {
                            $ai = app(SuratAiAssistant::class);
                            $test = $ai->testConnection($ai->resolveConfig($pengaturan));

                            Notification::make()
                                ->title('Pengaturan AI disimpan & terhubung!')
                                ->body("{$test['message']} ({$test['provider']} • {$test['model']})")
                                ->success()
                                ->send();

                            return;
                        } catch (\RuntimeException $e) {
                            Notification::make()
                                ->title('Pengaturan disimpan, namun uji koneksi gagal')
                                ->body($e->getMessage())
                                ->warning()
                                ->send();

                            return;
                        }
                    }

                    Notification::make()
                        ->title('Pengaturan AI berhasil diperbarui')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make()->label('Tulis Berita Baru'),
        ];
    }
}

