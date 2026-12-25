<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherIdCardSeeder extends Seeder
{
    /**
     * Data guru dan karyawan SLB Negeri Grobogan dari dokumen Foto ID CARD.docx.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function records(): array
    {
        return [
            [
                'order' => 1,
                'name' => 'Sudarni, S.Pd.',
                'nip' => '19730326 200701 2 008',
                'position' => 'Kepala Sekolah',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/sudarni-spd.jpg',
                'bio' => 'Kepala SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Muda) • Golongan Darah: O',
            ],
            [
                'order' => 2,
                'name' => 'Alva Eka Arina, S.Pd., M.Pd.',
                'nip' => '19680914 199203 2 005',
                'position' => 'Guru Ahli Madya',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/alva-eka-arina.png',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Madya) • Golongan Darah: O',
            ],
            [
                'order' => 3,
                'name' => 'Krismiyati, S.Pd.',
                'nip' => '19660915 199202 2 002',
                'position' => 'Guru Ahli Madya',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/krismiyati.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Madya) • Golongan Darah: B',
            ],
            [
                'order' => 4,
                'name' => 'Siti Mukayanah, S.Pd.',
                'nip' => '19720417 200801 2 010',
                'position' => 'Guru Ahli Madya',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/siti-mukayanah.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Madya) • Golongan Darah: A',
            ],
            [
                'order' => 5,
                'name' => 'Burham, S.Pd.',
                'nip' => '19661206 200701 1 009',
                'position' => 'Guru Ahli Muda',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/burham.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Muda) • Golongan Darah: O',
            ],
            [
                'order' => 6,
                'name' => 'Murtini, S.Pd.',
                'nip' => '19740104 200801 2 004',
                'position' => 'Guru Ahli Muda',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/murtini.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Muda) • Golongan Darah: A',
            ],
            [
                'order' => 7,
                'name' => 'Erlinna Wijayanti, S.Pd.',
                'nip' => '19900412 202012 2 008',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/erlinna-wijayanti.png',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Pertama) • Golongan Darah: B',
            ],
            [
                'order' => 8,
                'name' => 'Zuhry Yudha Yuana Putra, S.Pd.',
                'nip' => '19940124 202012 1 008',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/zuhry-yudha.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PNS (Guru Ahli Pertama) • Golongan Darah: A',
            ],
            [
                'order' => 9,
                'name' => 'Ani Cholipah, S.Si.',
                'nip' => '19811225 202321 2 007',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/ani-cholipah.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK (Guru Ahli Pertama) • Golongan Darah: A',
            ],
            [
                'order' => 10,
                'name' => 'Anna Huriyyatul Maghfiroh, S.Pd.',
                'nip' => '19840612 202321 2 018',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => null,
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK (Guru Ahli Pertama)',
            ],
            [
                'order' => 11,
                'name' => 'Danao Kharisma Candra, S.Pd.',
                'nip' => '19911130 202321 1 010',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/danao-kharisma.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK (Guru Ahli Pertama)',
            ],
            [
                'order' => 12,
                'name' => 'Shara Asrinda Kusumawati, S.Pd.',
                'nip' => '19940902 202521 2 059',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/shara-asrinda.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK (Guru Ahli Pertama) • Golongan Darah: AB',
            ],
            [
                'order' => 13,
                'name' => 'Putri Firman Nadella, S.Pd.',
                'nip' => '19990717 202521 2 029',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/putri-firman.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK (Guru Ahli Pertama) • Golongan Darah: AB',
            ],
            [
                'order' => 14,
                'name' => 'Alifah Nur Azizah, S.Pd.',
                'nip' => '20001210 202521 2 019',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/alifah-nur-azizah.png',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK (Guru Ahli Pertama) • Golongan Darah: O',
            ],
            [
                'order' => 15,
                'name' => 'Navila Richu Firdaus, S.Pd.',
                'nip' => '20001230 202521 2 015',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/navila-richu.png',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK (Guru Ahli Pertama) • Golongan Darah: B',
            ],
            [
                'order' => 16,
                'name' => 'Dita Yulia Nusworosari, S.Pd.',
                'nip' => '19920708 202521 2 104',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/dita-yulia.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Guru Ahli Pertama) • Golongan Darah: O',
            ],
            [
                'order' => 17,
                'name' => 'Mukhlishin, S.Pd.I.',
                'nip' => '19860516 202521 1 083',
                'position' => 'Guru Ahli Pertama',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/mukhlishin.jpg',
                'bio' => 'Guru SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Guru Ahli Pertama) • Golongan Darah: AB',
            ],
            [
                'order' => 18,
                'name' => 'Innayah, S.Pd.',
                'nip' => null,
                'position' => 'Guru Tamu',
                'subject' => null,
                'type' => 'guru',
                'photo' => 'teachers/innayah.jpg',
                'bio' => 'Guru Tamu SLB Negeri Grobogan • Golongan Darah: B',
            ],
            [
                'order' => 19,
                'name' => 'Linda Suryanti',
                'nip' => '19830105 202521 2 006',
                'position' => 'Pengadministrasi Perkantoran',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/linda-suryanti.png',
                'bio' => 'Tenaga Kependidikan SLB Negeri Grobogan • Status Kepegawaian: PPPK (Pengadministrasi Perkantoran) • Golongan Darah: AB',
            ],
            [
                'order' => 20,
                'name' => 'Faridha, S.Pd.',
                'nip' => '19771107 202521 2 016',
                'position' => 'Penata Layanan Operasional',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/faridha.jpg',
                'bio' => 'Tenaga Kependidikan SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Penata Layanan Operasional) • Golongan Darah: O',
            ],
            [
                'order' => 21,
                'name' => 'Afifatut Dzuriyah, S.Kom.',
                'nip' => '19930224 202521 2 061',
                'position' => 'Penata Layanan Operasional',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/afifatut-dzuriyah.jpg',
                'bio' => 'Tenaga Kependidikan SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Penata Layanan Operasional) • Golongan Darah: B',
            ],
            [
                'order' => 22,
                'name' => 'Febrian Putra Bamega, S.Pd.',
                'nip' => '19970220 202521 1 036',
                'position' => 'Penata Layanan Operasional',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/febrian-putra.jpg',
                'bio' => 'Tenaga Kependidikan SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Penata Layanan Operasional) • Golongan Darah: AB',
            ],
            [
                'order' => 23,
                'name' => 'Sunu Mahono',
                'nip' => '19780602 202521 1 037',
                'position' => 'Operator Layanan Operasional',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/sunu-mahono.jpg',
                'bio' => 'Tenaga Kependidikan SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Operator Layanan Operasional)',
            ],
            [
                'order' => 24,
                'name' => 'Ismail Jati Kuncoro',
                'nip' => '19940917 202521 1 047',
                'position' => 'Operator Layanan Operasional',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/ismail-jati.jpg',
                'bio' => 'Tenaga Kependidikan SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Operator Layanan Operasional)',
            ],
            [
                'order' => 25,
                'name' => 'Dedik Ardianto',
                'nip' => '19990204 202521 1 029',
                'position' => 'Operator Layanan Operasional',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/dedik-ardianto.jpg',
                'bio' => 'Tenaga Kependidikan SLB Negeri Grobogan • Status Kepegawaian: PPPK PW (Operator Layanan Operasional) • Golongan Darah: O',
            ],
            [
                'order' => 26,
                'name' => 'Que Sierra Mentari Ammarkhan',
                'nip' => null,
                'position' => 'Tenaga Kependidikan (OS)',
                'subject' => null,
                'type' => 'tendik',
                'photo' => 'teachers/que-sierra.jpg',
                'bio' => 'Tenaga Kependidikan (OS) SLB Negeri Grobogan • Golongan Darah: B',
            ],
        ];
    }

    public function run(): void
    {
        $existing = Teacher::query()->get();

        foreach (self::records() as $row) {
            $normTargetName = self::normalizeBaseName($row['name']);
            $normTargetNip = self::normalizeDigits($row['nip']);

            $match = $existing->first(function (Teacher $t) use ($normTargetName, $normTargetNip) {
                $existingNip = self::normalizeDigits($t->nip);
                if ($normTargetNip !== '' && $existingNip === $normTargetNip) {
                    return true;
                }

                return self::normalizeBaseName($t->name) === $normTargetName;
            });

            $payload = [
                'name' => $row['name'],
                'nip' => $row['nip'],
                'position' => $row['position'],
                'subject' => $row['subject'],
                'type' => $row['type'],
                'photo' => $row['photo'],
                'bio' => $row['bio'],
                'order' => $row['order'],
                'is_active' => true,
            ];

            if ($match) {
                $match->update($payload);
            } else {
                $created = Teacher::create($payload);
                $existing->push($created);
            }
        }
    }

    protected static function normalizeBaseName(?string $name): string
    {
        $base = explode(',', trim((string) $name))[0];

        return preg_replace('/[^a-z0-9]/', '', strtolower($base)) ?? '';
    }

    protected static function normalizeDigits(?string $value): string
    {
        return preg_replace('/\D/', '', (string) $value) ?? '';
    }
}
