<?php

namespace App\Services;

use Carbon\Carbon;
use DOMDocument;
use DOMElement;
use DOMNode;
use RuntimeException;
use ZipArchive;

class SuratDocxGenerator
{
    public const HARI_ID = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    public const BULAN_ID = [
        '',
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember',
    ];

    public const ROMAWI = [
        '',
        'I',
        'II',
        'III',
        'IV',
        'V',
        'VI',
        'VII',
        'VIII',
        'IX',
        'X',
        'XI',
        'XII',
    ];

    public function parseDate(?string $dateStr): Carbon
    {
        if (empty($dateStr)) {
            return Carbon::today();
        }

        return Carbon::parse(trim($dateStr));
    }

    public function formatTanggalId(?string $dateStr): string
    {
        if (empty($dateStr)) {
            return '';
        }

        try {
            $d = $this->parseDate($dateStr);

            return $d->day . ' ' . self::BULAN_ID[$d->month] . ' ' . $d->year;
        } catch (\Throwable) {
            return (string) $dateStr;
        }
    }

    public function formatTanggalDdMmYyyy(?string $dateStr): string
    {
        if (empty($dateStr)) {
            return '';
        }

        try {
            $d = $this->parseDate($dateStr);

            return sprintf('%02d-%02d-%04d', $d->day, $d->month, $d->year);
        } catch (\Throwable) {
            return (string) $dateStr;
        }
    }

    public function formatHariTanggalId(?string $startStr, ?string $endStr = null): string
    {
        if (empty($startStr)) {
            return '';
        }

        try {
            $d1 = $this->parseDate($startStr);
            $h1 = self::HARI_ID[$d1->dayOfWeekIso - 1];

            if (empty($endStr) || trim($endStr) === trim($startStr)) {
                return "{$h1}, {$d1->day} " . self::BULAN_ID[$d1->month] . " {$d1->year}";
            }

            $d2 = $this->parseDate($endStr);
            $h2 = self::HARI_ID[$d2->dayOfWeekIso - 1];

            if ($d1->year === $d2->year && $d1->month === $d2->month) {
                return "{$h1} s.d. {$h2}, {$d1->day} s.d. {$d2->day} " . self::BULAN_ID[$d1->month] . " {$d1->year}";
            }

            if ($d1->year === $d2->year) {
                return "{$h1}, {$d1->day} " . self::BULAN_ID[$d1->month] . " s.d. {$h2}, {$d2->day} " . self::BULAN_ID[$d2->month] . " {$d1->year}";
            }

            return "{$h1}, {$d1->day} " . self::BULAN_ID[$d1->month] . " {$d1->year} s.d. {$h2}, {$d2->day} " . self::BULAN_ID[$d2->month] . " {$d2->year}";
        } catch (\Throwable) {
            return (string) $startStr;
        }
    }

    public function terbilangId(int $n): string
    {
        $satuan = [
            '',
            'satu',
            'dua',
            'tiga',
            'empat',
            'lima',
            'enam',
            'tujuh',
            'delapan',
            'sembilan',
            'sepuluh',
            'sebelas',
        ];

        if ($n < 0) {
            return 'minus ' . $this->terbilangId(-$n);
        }
        if ($n < 12) {
            return $satuan[$n];
        }
        if ($n < 20) {
            return $satuan[$n - 10] . ' belas';
        }
        if ($n < 100) {
            $puluh = intdiv($n, 10);
            $sisa = $n % 10;

            return $satuan[$puluh] . ' puluh' . ($sisa ? ' ' . $satuan[$sisa] : '');
        }
        if ($n < 200) {
            $sisa = $n - 100;

            return 'seratus' . ($sisa ? ' ' . $this->terbilangId($sisa) : '');
        }
        if ($n < 1000) {
            $ratus = intdiv($n, 100);
            $sisa = $n % 100;

            return $satuan[$ratus] . ' ratus' . ($sisa ? ' ' . $this->terbilangId($sisa) : '');
        }

        return (string) $n;
    }

    /**
     * @return array{0: int, 1: string}
     */
    public function hitungLamaHari(?string $startStr, ?string $endStr): array
    {
        try {
            $d1 = $this->parseDate($startStr)->startOfDay();
            $d2 = (!empty($endStr) ? $this->parseDate($endStr) : $d1)->startOfDay();
            $days = max(1, (int) $d1->diffInDays($d2, false) + 1);

            return [$days, "{$days} (" . $this->terbilangId($days) . ') Hari'];
        } catch (\Throwable) {
            return [1, '1 (satu) Hari'];
        }
    }

    public function bulanRomawi(?string $dateStr = null): string
    {
        try {
            $d = $dateStr ? $this->parseDate($dateStr) : Carbon::today();

            return self::ROMAWI[$d->month] ?? 'I';
        } catch (\Throwable) {
            return self::ROMAWI[Carbon::today()->month] ?? 'I';
        }
    }

    public function formatNipWithPrefix(?string $nip, bool $dot = true): string
    {
        $val = trim((string) ($nip ?? ''));
        if ($val === '' || $val === '-') {
            return '-';
        }
        if (str_starts_with(strtoupper($val), 'NIP')) {
            return $val;
        }
        $prefix = $dot ? 'NIP. ' : 'NIP ';

        return $prefix . $val;
    }

    // ---------------- XML / DOCX Helpers ----------------

    /**
     * @return array<int, DOMElement>
     */
    private function directChildren(DOMNode $parent, ?string $tagName = null): array
    {
        $out = [];
        foreach ($parent->childNodes as $ch) {
            if ($ch instanceof DOMElement) {
                if ($tagName === null || $ch->tagName === $tagName) {
                    $out[] = $ch;
                }
            }
        }

        return $out;
    }

    private function getFirstRpr(DOMElement $p): ?DOMElement
    {
        $runs = $this->directChildren($p, 'w:r');
        foreach (array_reverse($runs) as $r) {
            $rprs = $this->directChildren($r, 'w:rPr');
            if (!empty($rprs)) {
                /** @var DOMElement $clone */
                $clone = $rprs[0]->cloneNode(true);

                return $clone;
            }
        }

        $pprs = $this->directChildren($p, 'w:pPr');
        if (!empty($pprs)) {
            $rprs = $this->directChildren($pprs[0], 'w:rPr');
            if (!empty($rprs)) {
                /** @var DOMElement $clone */
                $clone = $rprs[0]->cloneNode(true);

                return $clone;
            }
        }

        return null;
    }

    private function makeTextRun(DOMDocument $doc, string $text, ?DOMElement $rpr = null): DOMElement
    {
        $r = $doc->createElement('w:r');
        if ($rpr !== null) {
            $r->appendChild($rpr->cloneNode(true));
        }

        $t = $doc->createElement('w:t');
        if (str_starts_with($text, ' ') || str_ends_with($text, ' ') || str_contains($text, '  ')) {
            $t->setAttribute('xml:space', 'preserve');
        }
        $t->appendChild($doc->createTextNode($text));
        $r->appendChild($t);

        return $r;
    }

    private function clearRunsKeepPpr(DOMElement $p): void
    {
        $toRemove = [];
        foreach ($p->childNodes as $ch) {
            if (!($ch instanceof DOMElement && $ch->tagName === 'w:pPr')) {
                $toRemove[] = $ch;
            }
        }
        foreach ($toRemove as $node) {
            $p->removeChild($node);
        }
    }

    private function setParagraphText(DOMDocument $doc, DOMElement $p, string $text): void
    {
        $rpr = $this->getFirstRpr($p);
        $this->clearRunsKeepPpr($p);
        if ($text !== '') {
            $p->appendChild($this->makeTextRun($doc, $text, $rpr));
        }
    }

    private function setParagraphTabsWrappedText(DOMDocument $doc, DOMElement $p, string $text): void
    {
        $rpr = $this->getFirstRpr($p);
        $this->clearRunsKeepPpr($p);

        $r1 = $doc->createElement('w:r');
        if ($rpr !== null) {
            $r1->appendChild($rpr->cloneNode(true));
        }
        $r1->appendChild($doc->createElement('w:tab'));
        $p->appendChild($r1);

        $p->appendChild($this->makeTextRun($doc, $text, $rpr));

        $r2 = $doc->createElement('w:r');
        if ($rpr !== null) {
            $r2->appendChild($rpr->cloneNode(true));
        }
        $r2->appendChild($doc->createElement('w:tab'));
        $p->appendChild($r2);
    }

    private function setParagraphAfterColon(
        DOMDocument $doc,
        DOMElement $p,
        string $newValue,
        string $spaceAfterColon = ' '
    ): void {
        $rpr = $this->getFirstRpr($p);
        $foundColon = false;
        $toRemove = [];

        foreach ($p->childNodes as $ch) {
            if (!($ch instanceof DOMElement)) {
                continue;
            }
            if ($ch->tagName === 'w:pPr') {
                continue;
            }
            if ($ch->tagName === 'w:proofErr') {
                $toRemove[] = $ch;
                continue;
            }
            if ($foundColon) {
                $toRemove[] = $ch;
                continue;
            }
            if ($ch->tagName === 'w:r') {
                $tNodes = $ch->getElementsByTagName('t');
                if ($tNodes->length === 0) {
                    $tNodes = $ch->getElementsByTagName('w:t');
                }
                foreach ($tNodes as $t) {
                    if (!($t instanceof DOMElement)) {
                        continue;
                    }
                    $txt = $t->firstChild ? (string) $t->firstChild->nodeValue : '';
                    if (str_contains($txt, ':')) {
                        $idx = strpos($txt, ':');
                        $kept = substr($txt, 0, $idx + 1);
                        if ($t->firstChild) {
                            $t->firstChild->nodeValue = $kept;
                        } else {
                            $t->appendChild($doc->createTextNode($kept));
                        }
                        if (str_starts_with($kept, ' ') || str_ends_with($kept, ' ')) {
                            $t->setAttribute('xml:space', 'preserve');
                        }
                        $foundColon = true;

                        $afterThisT = false;
                        $rToRemove = [];
                        foreach ($ch->childNodes as $rChild) {
                            if ($rChild === $t) {
                                $afterThisT = true;
                            } elseif ($afterThisT && $rChild instanceof DOMElement && $rChild->tagName === 'w:t') {
                                $rToRemove[] = $rChild;
                            }
                        }
                        foreach ($rToRemove as $rm) {
                            $ch->removeChild($rm);
                        }
                        break;
                    }
                }
            }
        }

        foreach ($toRemove as $node) {
            if ($node->parentNode === $p) {
                $p->removeChild($node);
            }
        }

        if ($foundColon) {
            $valText = $newValue !== '' ? ($spaceAfterColon . $newValue) : '';
            if ($valText !== '') {
                $p->appendChild($this->makeTextRun($doc, $valText, $rpr));
            }
        } else {
            $this->setParagraphText($doc, $p, $newValue);
        }
    }

    private function setParagraphLabelAndValue(
        DOMDocument $doc,
        DOMElement $p,
        string $label,
        int $tabCount,
        string $value
    ): void {
        $rpr = $this->getFirstRpr($p);
        $this->clearRunsKeepPpr($p);
        $p->appendChild($this->makeTextRun($doc, $label, $rpr));

        for ($i = 0; $i < $tabCount; $i++) {
            $rTab = $doc->createElement('w:r');
            if ($rpr !== null) {
                $rTab->appendChild($rpr->cloneNode(true));
            }
            $rTab->appendChild($doc->createElement('w:tab'));
            $p->appendChild($rTab);
        }

        $p->appendChild($this->makeTextRun($doc, ": {$value}", $rpr));
    }

    /**
     * @param array<int, string> $lines
     */
    private function setCellMultiline(
        DOMDocument $doc,
        DOMElement $tc,
        array $lines,
        string $prefixFirst = ''
    ): void {
        $ps = $this->directChildren($tc, 'w:p');
        if (empty($ps)) {
            return;
        }

        /** @var DOMElement $proto */
        $proto = $ps[0]->cloneNode(true);
        foreach ($ps as $p) {
            $tc->removeChild($p);
        }

        $cleanLines = !empty($lines) ? array_values($lines) : [''];
        foreach ($cleanLines as $idx => $ln) {
            /** @var DOMElement $newP */
            $newP = $proto->cloneNode(true);
            $txt = ($idx === 0 && $prefixFirst !== '') ? ($prefixFirst . $ln) : $ln;
            $this->setParagraphText($doc, $newP, $txt);
            $tc->appendChild($newP);
        }
    }

    private function makeSignatureAnchorRun(
        DOMDocument $doc,
        int $docPrId,
        int $cx,
        int $cy,
        int $offsetX = 180000,
        int $offsetY = -20000
    ): DOMElement {
        $r = $doc->createElement('w:r');
        $xml = '<w:drawing xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '
            . 'xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" '
            . 'xmlns:wp14="http://schemas.microsoft.com/office/word/2010/wordprocessingDrawing" '
            . 'xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" '
            . 'xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<wp:anchor distT="0" distB="0" distL="0" distR="0" simplePos="0" relativeHeight="251660288" behindDoc="1" locked="0" layoutInCell="1" allowOverlap="1">'
            . '<wp:simplePos x="0" y="0"/>'
            . '<wp:positionH relativeFrom="column"><wp:posOffset>' . $offsetX . '</wp:posOffset></wp:positionH>'
            . '<wp:positionV relativeFrom="paragraph"><wp:posOffset>' . $offsetY . '</wp:posOffset></wp:positionV>'
            . '<wp:extent cx="' . $cx . '" cy="' . $cy . '"/>'
            . '<wp:effectExtent l="0" t="0" r="0" b="0"/>'
            . '<wp:wrapNone/>'
            . '<wp:docPr id="' . $docPrId . '" name="TtdKepsek_' . $docPrId . '"/>'
            . '<wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect="1"/></wp:cNvGraphicFramePr>'
            . '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:pic><pic:nvPicPr><pic:cNvPr id="' . ($docPrId + 100) . '" name="TtdKepsek_' . $docPrId . '.png"/>'
            . '<pic:cNvPicPr><a:picLocks noChangeAspect="1" noChangeArrowheads="1"/></pic:cNvPicPr></pic:nvPicPr>'
            . '<pic:blipFill><a:blip r:embed="rIdTtdKepsek" cstate="print"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>'
            . '<pic:spPr bwMode="auto"><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cx . '" cy="' . $cy . '"/></a:xfrm>'
            . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/><a:ln><a:noFill/></a:ln></pic:spPr>'
            . '</pic:pic></a:graphicData></a:graphic>'
            . '</wp:anchor></w:drawing>';

        $frag = new DOMDocument('1.0', 'UTF-8');
        $frag->loadXML($xml);
        if ($frag->documentElement) {
            $r->appendChild($doc->importNode($frag->documentElement, true));
        }

        return $r;
    }

    private function appendSignatureToParagraph(
        DOMDocument $doc,
        DOMElement $p,
        int $docPrId,
        int $cx = 720000,
        int $cy = 608400,
        int $offsetX = 180000,
        int $offsetY = -20000
    ): void {
        $p->appendChild($this->makeSignatureAnchorRun($doc, $docPrId, $cx, $cy, $offsetX, $offsetY));
    }

    private function transformDocx(string $templatePath, string $outputPath, callable $transformFn, ?string $signaturePath = null): void
    {
        $dir = dirname($outputPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (!copy($templatePath, $outputPath)) {
            throw new RuntimeException("Gagal menyalin template DOCX ke {$outputPath}");
        }

        $zip = new ZipArchive();
        if ($zip->open($outputPath) !== true) {
            throw new RuntimeException("Gagal membuka file DOCX {$outputPath}");
        }

        $docXml = $zip->getFromName('word/document.xml');
        if ($docXml === false) {
            $zip->close();
            throw new RuntimeException('File word/document.xml tidak ditemukan di dalam template.');
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = true;
        $dom->formatOutput = false;
        if (!$dom->loadXML($docXml, LIBXML_PARSEHUGE)) {
            $zip->close();
            throw new RuntimeException('Gagal mengurai XML word/document.xml.');
        }

        $transformFn($dom);

        $newDocXml = $dom->saveXML();
        if ($newDocXml === false) {
            $zip->close();
            throw new RuntimeException('Gagal menyimpan XML word/document.xml.');
        }

        $zip->addFromString('word/document.xml', $newDocXml);

        if ($signaturePath !== null && is_file($signaturePath)) {
            $zip->addFile($signaturePath, 'word/media/ttd_kepsek.png');

            $relsXml = $zip->getFromName('word/_rels/document.xml.rels');
            if ($relsXml !== false) {
                $relsDom = new DOMDocument('1.0', 'UTF-8');
                $relsDom->preserveWhiteSpace = true;
                $relsDom->formatOutput = false;
                if ($relsDom->loadXML($relsXml)) {
                    $relsRoot = $relsDom->documentElement;
                    if ($relsRoot instanceof DOMElement) {
                        $exists = false;
                        foreach ($relsRoot->getElementsByTagName('Relationship') as $rel) {
                            if ($rel instanceof DOMElement && $rel->getAttribute('Id') === 'rIdTtdKepsek') {
                                $exists = true;
                                break;
                            }
                        }
                        if (!$exists) {
                            $newRel = $relsDom->createElement('Relationship');
                            $newRel->setAttribute('Id', 'rIdTtdKepsek');
                            $newRel->setAttribute('Type', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/image');
                            $newRel->setAttribute('Target', 'media/ttd_kepsek.png');
                            $relsRoot->appendChild($newRel);
                        }
                        $updatedRels = $relsDom->saveXML();
                        if ($updatedRels !== false) {
                            $zip->addFromString('word/_rels/document.xml.rels', $updatedRels);
                        }
                    }
                }
            }
        }

        $zip->close();
    }

    // ---------------- Public Generators ----------------

    public function generateSpt(array $data, string $templatePath, string $outputPath): string
    {
        $includeSig = !empty($data['sertakan_ttd']);
        $sigPath = $includeSig ? ($data['signature_path'] ?? resource_path('templates/surat/ttd_kepsek.png')) : null;
        if ($sigPath && !is_file($sigPath)) {
            $sigPath = null;
        }

        $this->transformDocx($templatePath, $outputPath, function (DOMDocument $doc) use ($data, $sigPath): void {
            $body = $doc->getElementsByTagName('body')->item(0) ?? $doc->getElementsByTagName('w:body')->item(0);
            if (!$body instanceof DOMElement) {
                throw new RuntimeException('Element w:body tidak ditemukan di template SPT.');
            }
            $children = $this->directChildren($body);

            // 1. Nomor Surat -> body[9]
            $nomor = trim((string) ($data['nomor_spt'] ?? ''));
            $this->setParagraphText($doc, $children[9], "Nomor : {$nomor}");

            // 2. Dasar -> body[11] table R0 C2
            $tblDasar = $children[11];
            $rowDasar = $this->directChildren($tblDasar, 'w:tr')[0];
            $cellDasar = $this->directChildren($rowDasar, 'w:tc')[2];
            $dasarRaw = trim((string) ($data['dasar'] ?? '-')) ?: '-';
            $dasarLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $dasarRaw)), fn ($v) => $v !== ''));
            if (empty($dasarLines)) {
                $dasarLines = ['-'];
            }
            $this->setCellMultiline($doc, $cellDasar, $dasarLines);

            // 3. Kalimat pemberi tugas -> body[13]
            $pemberiTugas = trim((string) ($data['pemberi_tugas_kalimat'] ?? '')) ?: 'Kepala SLB Negeri Grobogan menugaskan kepada:';
            $this->setParagraphText($doc, $children[13], $pemberiTugas);

            // 4. Pegawai -> body[15], [16], [17]
            $pegawaiList = $data['pegawai'] ?? [];
            if (empty($pegawaiList)) {
                $pegawaiList = [['nama' => '-', 'nip' => '-', 'jabatan' => '-']];
            }

            $pNamaTpl = $children[15];
            $pNipTpl = $children[16];
            $pJabTpl = $children[17];
            $pSpacerTpl = $children[14];

            if (count($pegawaiList) === 1) {
                $pg = $pegawaiList[0];
                $this->setParagraphLabelAndValue($doc, $pNamaTpl, 'Nama', 3, trim((string) ($pg['nama'] ?? '-')) ?: '-');
                $this->setParagraphLabelAndValue($doc, $pNipTpl, 'NIP', 3, trim((string) ($pg['nip'] ?? '-')) ?: '-');
                $this->setParagraphLabelAndValue($doc, $pJabTpl, 'Jabatan', 2, trim((string) ($pg['jabatan'] ?? '-')) ?: '-');
            } else {
                /** @var DOMElement $namaProto */
                $namaProto = $pNamaTpl->cloneNode(true);
                /** @var DOMElement $nipProto */
                $nipProto = $pNipTpl->cloneNode(true);
                /** @var DOMElement $jabProto */
                $jabProto = $pJabTpl->cloneNode(true);
                /** @var DOMElement $spacerProto */
                $spacerProto = $pSpacerTpl->cloneNode(true);
                $anchor = $children[18];

                $body->removeChild($pNamaTpl);
                $body->removeChild($pNipTpl);
                $body->removeChild($pJabTpl);

                $totalPegawai = count($pegawaiList);
                foreach ($pegawaiList as $idx => $pg) {
                    $num = $idx + 1;
                    /** @var DOMElement $p1 */
                    $p1 = $namaProto->cloneNode(true);
                    /** @var DOMElement $p2 */
                    $p2 = $nipProto->cloneNode(true);
                    /** @var DOMElement $p3 */
                    $p3 = $jabProto->cloneNode(true);

                    $this->setParagraphLabelAndValue($doc, $p1, "{$num}. Nama", 2, trim((string) ($pg['nama'] ?? '-')) ?: '-');
                    $this->setParagraphLabelAndValue($doc, $p2, '    NIP', 3, trim((string) ($pg['nip'] ?? '-')) ?: '-');
                    $this->setParagraphLabelAndValue($doc, $p3, '    Jabatan', 2, trim((string) ($pg['jabatan'] ?? '-')) ?: '-');

                    $body->insertBefore($p1, $anchor);
                    $body->insertBefore($p2, $anchor);
                    $body->insertBefore($p3, $anchor);

                    if ($num < $totalPegawai) {
                        /** @var DOMElement $sp */
                        $sp = $spacerProto->cloneNode(true);
                        $this->setParagraphText($doc, $sp, '');
                        $body->insertBefore($sp, $anchor);
                    }
                }
            }

            // Re-read children in case multiple pegawai were inserted
            $children = $this->directChildren($body);
            $countPegawai = count($pegawaiList);
            $offset = $countPegawai > 1 ? (($countPegawai - 1) * 3 + max(0, $countPegawai - 1)) : 0;

            // 5. Maksud / Untuk -> body[20 + offset]
            $untukRaw = trim((string) ($data['maksud'] ?? ''));
            if (str_starts_with(strtolower($untukRaw), 'untuk ')) {
                $untukText = str_ends_with($untukRaw, ':') ? $untukRaw : "{$untukRaw} pada :";
            } else {
                $untukText = $untukRaw !== '' ? "Untuk {$untukRaw} pada :" : 'Untuk melaksanakan tugas pada :';
            }
            $this->setParagraphText($doc, $children[20 + $offset], $untukText);

            // 6. Hari / Tanggal -> body[21 + offset]
            $hariTgl = trim((string) ($data['hari_tanggal_spt'] ?? ''));
            if ($hariTgl === '') {
                $hariTgl = $this->formatHariTanggalId($data['tanggal_mulai'] ?? '', $data['tanggal_selesai'] ?? '');
            }
            $this->setParagraphLabelAndValue($doc, $children[21 + $offset], 'Hari / Tanggal', 1, $hariTgl);

            // 7. Tempat -> body[22 + offset]
            $tempat = trim((string) ($data['tempat_tujuan'] ?? '-')) ?: '-';
            $this->setParagraphLabelAndValue($doc, $children[22 + $offset], 'Tempat', 2, $tempat);

            // 8. Penutup -> body[24 + offset]
            $penutup = trim((string) ($data['penutup_spt'] ?? ($data['penutup'] ?? '')));
            if ($penutup !== '') {
                $this->setParagraphText($doc, $children[24 + $offset], $penutup);
            }

            // 9. Signature table -> body[27 + offset]
            $tblTtd = $children[27 + $offset];
            $rowsTtd = $this->directChildren($tblTtd, 'w:tr');
            $kota = trim((string) ($data['kota_penetapan'] ?? 'Grobogan')) ?: 'Grobogan';
            $tglSuratStr = trim((string) ($data['tanggal_surat_text'] ?? '')) ?: $this->formatTanggalId($data['tanggal_surat'] ?? '');
            $jabatanTtd = trim((string) ($data['jabatan_penandatangan'] ?? 'Kepala SLB Negeri Grobogan')) ?: 'Kepala SLB Negeri Grobogan';
            $namaTtd = trim((string) ($data['nama_penandatangan'] ?? 'Sudarni, S.Pd.')) ?: 'Sudarni, S.Pd.';
            $nipTtd = $this->formatNipWithPrefix($data['nip_penandatangan'] ?? '197303262007012008', true);

            $pR0 = $this->directChildren($this->directChildren($rowsTtd[0], 'w:tc')[0], 'w:p')[0];
            $this->setParagraphText($doc, $pR0, "{$kota}, {$tglSuratStr}");

            $pR1 = $this->directChildren($this->directChildren($rowsTtd[1], 'w:tc')[0], 'w:p')[0];
            $this->setParagraphText($doc, $pR1, $jabatanTtd);

            $pR3 = $this->directChildren($this->directChildren($rowsTtd[3], 'w:tc')[0], 'w:p')[0];
            $this->setParagraphText($doc, $pR3, $namaTtd);

            $pR4 = $this->directChildren($this->directChildren($rowsTtd[4], 'w:tc')[0], 'w:p')[0];
            $this->setParagraphText($doc, $pR4, $nipTtd);

            if ($sigPath !== null) {
                $pR2 = $this->directChildren($this->directChildren($rowsTtd[2], 'w:tc')[0], 'w:p')[0];
                $this->appendSignatureToParagraph($doc, $pR2, 910001, 720000, 608400, 320000, -15000);
            }
        }, $sigPath);

        return $outputPath;
    }

    public function generateSppd(array $data, string $templatePath, string $outputPath): string
    {
        $includeSig = !empty($data['sertakan_ttd']);
        $sigPath = $includeSig ? ($data['signature_path'] ?? resource_path('templates/surat/ttd_kepsek.png')) : null;
        if ($sigPath && !is_file($sigPath)) {
            $sigPath = null;
        }

        $this->transformDocx($templatePath, $outputPath, function (DOMDocument $doc) use ($data, $sigPath): void {
            $body = $doc->getElementsByTagName('body')->item(0) ?? $doc->getElementsByTagName('w:body')->item(0);
            if (!$body instanceof DOMElement) {
                throw new RuntimeException('Element w:body tidak ditemukan di template SPPD.');
            }
            $children = $this->directChildren($body);

            // 1. Nomor SPPD -> body[8]
            $nomorSppd = trim((string) ($data['nomor_sppd'] ?? ''));
            $this->setParagraphTabsWrappedText($doc, $children[8], "Nomor : {$nomorSppd}");

            // 2. Main SPPD Table -> body[10]
            $tbl10 = $children[10];
            $rows10 = $this->directChildren($tbl10, 'w:tr');

            $cellPs = function (int $rowIdx, int $colIdx) use ($rows10): array {
                $tc = $this->directChildren($rows10[$rowIdx], 'w:tc')[$colIdx];

                return $this->directChildren($tc, 'w:p');
            };

            // Row 0: Pejabat Pembuat Komitmen
            $ppkJabatan = trim((string) ($data['ppk_jabatan'] ?? 'Kepala Sekolah')) ?: 'Kepala Sekolah';
            $this->setParagraphText($doc, $cellPs(0, 2)[0], $ppkJabatan);

            // Row 1: Nama / NIP Pegawai
            $peg = $data['pegawai_utama'] ?? [];
            $namaPeg = trim((string) ($peg['nama'] ?? '-')) ?: '-';
            $nipPeg = $this->formatNipWithPrefix($peg['nip'] ?? '-', true);
            $r1Ps = $cellPs(1, 2);
            $this->setParagraphText($doc, $r1Ps[0], $namaPeg);
            $this->setParagraphText($doc, $r1Ps[1], $nipPeg !== '-' ? $nipPeg : 'NIP. -');

            // Row 2: Pangkat/Gol, Jabatan/Instansi, Tingkat Biaya
            $pangkatGol = trim((string) ($peg['pangkat_golongan'] ?? '-')) ?: '-';
            $jabatan = trim((string) ($peg['jabatan'] ?? '-')) ?: '-';
            $instansi = trim((string) ($peg['instansi'] ?? 'SLB Negeri Grobogan')) ?: 'SLB Negeri Grobogan';
            $jabatanInstansi = ($instansi !== '' && !str_contains(strtolower($jabatan), strtolower($instansi)))
                ? "{$jabatan} / {$instansi}"
                : $jabatan;
            $tingkatBiaya = trim((string) ($data['tingkat_biaya'] ?? ''));
            $r2Ps = $cellPs(2, 2);
            $this->setParagraphText($doc, $r2Ps[0], "a.  {$pangkatGol}");
            $this->setParagraphText($doc, $r2Ps[1], "b.  {$jabatanInstansi}");
            $this->setParagraphText($doc, $r2Ps[2], $tingkatBiaya !== '' ? "c.  {$tingkatBiaya}" : 'c.  ');

            // Row 3: Maksud Perjalanan Dinas
            $maksud = trim((string) ($data['maksud'] ?? '-')) ?: '-';
            $this->setParagraphText($doc, $cellPs(3, 2)[0], $maksud);

            // Row 4: Alat angkut
            $alatAngkut = trim((string) ($data['alat_angkut'] ?? 'Kendaraan Umum / Pribadi')) ?: 'Kendaraan Umum / Pribadi';
            $this->setParagraphText($doc, $cellPs(4, 2)[0], $alatAngkut);

            // Row 5: Tempat berangkat & Tempat Tujuan
            $tempatBerangkat = trim((string) ($data['tempat_berangkat'] ?? 'SLB Negeri Grobogan')) ?: 'SLB Negeri Grobogan';
            $tempatTujuan = trim((string) ($data['tempat_tujuan'] ?? '-')) ?: '-';
            $r5Ps = $cellPs(5, 2);
            $this->setParagraphText($doc, $r5Ps[0], "a.   {$tempatBerangkat}");
            $this->setParagraphText($doc, $r5Ps[1], "b.   {$tempatTujuan}");

            // Row 6: Lama, Tanggal berangkat, Tanggal kembali
            $tglBerangkat = (string) ($data['tanggal_mulai'] ?? '');
            $tglKembali = (string) ($data['tanggal_selesai'] ?? $tglBerangkat);
            [, $lamaAuto] = $this->hitungLamaHari($tglBerangkat, $tglKembali);
            $lamaText = trim((string) ($data['lama_perjalanan'] ?? '')) ?: $lamaAuto;
            $tglBerangkatText = trim((string) ($data['tanggal_berangkat_text'] ?? '')) ?: $this->formatTanggalId($tglBerangkat);
            $tglKembaliText = trim((string) ($data['tanggal_kembali_text'] ?? '')) ?: $this->formatTanggalId($tglKembali);

            $r6Ps = $cellPs(6, 2);
            $this->setParagraphText($doc, $r6Ps[0], "a.   {$lamaText}");
            $this->setParagraphText($doc, $r6Ps[1], "b.   {$tglBerangkatText}");
            $this->setParagraphText($doc, $r6Ps[2], "c.   {$tglKembaliText}");

            // Row 7: Pengikut
            $pengikutRaw = trim((string) ($data['pengikut'] ?? ''));
            $tcPengikut = $this->directChildren($rows10[7], 'w:tc')[2];
            if ($pengikutRaw !== '') {
                $pengikutLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $pengikutRaw)), fn ($v) => $v !== ''));
                $this->setCellMultiline($doc, $tcPengikut, $pengikutLines ?: ['']);
            } else {
                $this->setCellMultiline($doc, $tcPengikut, ['']);
            }

            // Row 8: Pembebanan Anggaran
            $anggaranInstansi = trim((string) ($data['anggaran_instansi'] ?? ''));
            $anggaranAkun = trim((string) ($data['anggaran_akun'] ?? '5.2.2.15.01')) ?: '5.2.2.15.01';
            $r8Ps = $cellPs(8, 2);
            $this->setParagraphText($doc, $r8Ps[1], $anggaranInstansi !== '' ? "a.   {$anggaranInstansi}" : 'a.   ');
            $this->setParagraphText($doc, $r8Ps[2], $anggaranAkun !== '' ? "b.  {$anggaranAkun}" : 'b.  ');

            // Row 9: Keterangan lain-lain
            $ketLain = trim((string) ($data['keterangan_lain'] ?? ''));
            $this->setParagraphText($doc, $cellPs(9, 2)[0], $ketLain);

            // Row 10: Dikeluarkan di
            $kota = trim((string) ($data['kota_penetapan'] ?? 'Grobogan')) ?: 'Grobogan';
            $r10C1 = $this->directChildren($rows10[10], 'w:tc')[1];
            $this->setParagraphText($doc, $this->directChildren($r10C1, 'w:p')[0], "  Dikeluarkan di : {$kota} ");

            // 3. Signature Table -> body[11]
            $tbl11 = $children[11];
            $rows11 = $this->directChildren($tbl11, 'w:tr');
            $tglSuratText = trim((string) ($data['tanggal_surat_text'] ?? '')) ?: $this->formatTanggalId($data['tanggal_surat'] ?? '');
            $jabatanPa = trim((string) ($data['jabatan_pa_kpa'] ?? 'Pengguna Anggaran/Kuasa Pengguna Anggaran')) ?: 'Pengguna Anggaran/Kuasa Pengguna Anggaran';
            $namaTtd = trim((string) ($data['nama_penandatangan'] ?? 'Sudarni, S.Pd.')) ?: 'Sudarni, S.Pd.';
            $nipRaw = trim((string) ($data['nip_penandatangan'] ?? '197303262007012008')) ?: '197303262007012008';

            $t11Ps = fn (int $rIdx): array => $this->directChildren($this->directChildren($rows11[$rIdx], 'w:tc')[1], 'w:p');

            $this->setParagraphText($doc, $t11Ps(0)[0], "Pada Tanggal : {$tglSuratText}");
            $this->setParagraphText($doc, $t11Ps(1)[0], "Ditetapkan di {$kota}");
            $this->setParagraphText($doc, $t11Ps(2)[0], "Tanggal {$tglSuratText}");

            $r3Ps = $t11Ps(3);
            $this->setParagraphText($doc, $r3Ps[0], "{$jabatanPa} ");
            $this->setParagraphText($doc, $r3Ps[4], $namaTtd);
            $this->setParagraphText($doc, $t11Ps(4)[0], $this->formatNipWithPrefix($nipRaw, false));

            // 4. Page 2 Nested Table -> body[12]
            $nestedTbl = $children[12]->getElementsByTagName('tbl')->item(0) ?? $children[12]->getElementsByTagName('w:tbl')->item(0);
            if (!$nestedTbl instanceof DOMElement) {
                throw new RuntimeException('Nested table SPPD Halaman 2 tidak ditemukan.');
            }
            $rowsN = $this->directChildren($nestedTbl, 'w:tr');

            $tempatSingkat = trim((string) ($data['tempat_kedudukan_singkat'] ?? 'SLBN Grobogan')) ?: 'SLBN Grobogan';
            $nipTtdDot = $this->formatNipWithPrefix($nipRaw, true);

            // Nested Row 0 (Section I)
            $nr0C1Ps = $this->directChildren($this->directChildren($rowsN[0], 'w:tc')[1], 'w:p');
            $this->setParagraphText($doc, $nr0C1Ps[8], $namaTtd);
            $this->setParagraphText($doc, $nr0C1Ps[9], $nipTtdDot);

            $nr0C2Ps = $this->directChildren($this->directChildren($rowsN[0], 'w:tc')[2], 'w:p');
            $this->setParagraphText($doc, $nr0C2Ps[0], ": {$tempatSingkat}   ");
            $this->setParagraphText($doc, $nr0C2Ps[2], ": {$tempatTujuan}");
            $this->setParagraphText($doc, $nr0C2Ps[3], ": {$tglBerangkatText}");

            // Nested Row 3 (Section IV & V/VI)
            $nr3C0Ps = $this->directChildren($this->directChildren($rowsN[3], 'w:tc')[0], 'w:p');
            $this->setParagraphAfterColon($doc, $nr3C0Ps[0], $tempatSingkat, '');
            $tglTibaDdMmYyyy = trim((string) ($data['tanggal_kembali_ddmmyyyy'] ?? '')) ?: $this->formatTanggalDdMmYyyy($tglKembali);
            $this->setParagraphAfterColon($doc, $nr3C0Ps[1], $tglTibaDdMmYyyy, '');
            $this->setParagraphText($doc, $nr3C0Ps[12], $namaTtd);
            $this->setParagraphText($doc, $nr3C0Ps[13], $nipTtdDot);

            $nr3C1Ps = $this->directChildren($this->directChildren($rowsN[3], 'w:tc')[1], 'w:p');
            $this->setParagraphText($doc, $nr3C1Ps[9], $namaTtd);
            $this->setParagraphText($doc, $nr3C1Ps[10], $nipTtdDot);

            if ($sigPath !== null) {
                // Hal 1 signature (tbl11 row 3 ps[1])
                $this->appendSignatureToParagraph($doc, $r3Ps[1], 910002, 680000, 574600, 220000, -10000);
                // Hal 2 Section I (nested row 0 col 1 ps[5])
                $this->appendSignatureToParagraph($doc, $nr0C1Ps[5], 910003, 560000, 473200, 220000, -10000);
                // Hal 2 Section IV (nested row 3 col 0 ps[5])
                $this->appendSignatureToParagraph($doc, $nr3C0Ps[5], 910004, 580000, 490100, 220000, 0);
                // Hal 2 Section V/VI (nested row 3 col 1 ps[4])
                $this->appendSignatureToParagraph($doc, $nr3C1Ps[4], 910005, 580000, 490100, 220000, 0);
            }
        }, $sigPath);

        return $outputPath;
    }

    /**
     * Hasilkan dokumen DOCX Surat Pemberitahuan resmi SLB Negeri Grobogan.
     */
    public function generatePemberitahuan(array $data, string $templatePath, string $outputPath): string
    {
        $includeSig = !empty($data['sertakan_ttd']);
        $sigPath = $includeSig ? ($data['signature_path'] ?? resource_path('templates/surat/ttd_kepsek.png')) : null;
        if ($sigPath && !is_file($sigPath)) {
            $sigPath = null;
        }

        $this->transformDocx($templatePath, $outputPath, function (DOMDocument $doc) use ($data, $sigPath): void {
            $body = $doc->getElementsByTagName('body')->item(0) ?? $doc->getElementsByTagName('w:body')->item(0);
            if (!$body instanceof DOMElement) {
                throw new RuntimeException('Element w:body tidak ditemukan di template Pemberitahuan.');
            }
            $children = $this->directChildren($body);

            $tblMeta = $children[8];
            $pSalam = $children[10];
            $pIsiProto = $children[11];
            $tblRincian = $children[12];
            $pPenutup = $children[13];
            $tblTtd = $children[15];
            $pTembSpacer = $children[16];
            $pTembHead = $children[17];
            $pTembProto = $children[18];

            // 1. Header Meta Table -> body[8]
            $metaRows = $this->directChildren($tblMeta, 'w:tr');
            $nomor = trim((string) ($data['nomor_pemberitahuan'] ?? '')) ?: '-';
            $sifat = trim((string) ($data['sifat'] ?? 'Penting')) ?: 'Penting';
            $lampiran = trim((string) ($data['lampiran'] ?? '-')) ?: '-';
            $hal = trim((string) ($data['hal'] ?? 'Pemberitahuan')) ?: 'Pemberitahuan';
            $kota = trim((string) ($data['kota_penetapan'] ?? 'Grobogan')) ?: 'Grobogan';
            $tglSuratStr = trim((string) ($data['tanggal_surat_text'] ?? '')) ?: $this->formatTanggalId($data['tanggal_surat'] ?? '');

            $r0Cells = $this->directChildren($metaRows[0], 'w:tc');
            $this->setParagraphText($doc, $this->directChildren($r0Cells[2], 'w:p')[0], $nomor);
            $this->setParagraphText($doc, $this->directChildren($r0Cells[3], 'w:p')[0], "{$kota}, {$tglSuratStr}");

            $r1Cells = $this->directChildren($metaRows[1], 'w:tc');
            $this->setParagraphText($doc, $this->directChildren($r1Cells[2], 'w:p')[0], $sifat);

            // Kepada Yth ... di ...
            $kepadaRaw = trim((string) ($data['kepada'] ?? 'Bapak/Ibu Wali Murid')) ?: 'Bapak/Ibu Wali Murid';
            $kepadaInputLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $kepadaRaw)), fn ($v) => $v !== ''));
            if (empty($kepadaInputLines)) {
                $kepadaInputLines = ['Bapak/Ibu Wali Murid'];
            }
            if (!preg_match('/^yth\.?/i', $kepadaInputLines[0])) {
                $kepadaInputLines[0] = 'Yth. ' . $kepadaInputLines[0];
            }
            $kepadaLines = array_merge(['Kepada'], $kepadaInputLines);
            $diTempat = trim((string) ($data['di_tempat'] ?? 'Tempat'));
            if ($diTempat !== '') {
                $cleanDi = preg_replace('/^di\s+/i', '', $diTempat);
                $kepadaLines[] = 'di ' . ($cleanDi !== '' ? $cleanDi : 'Tempat');
            }
            $this->setCellMultiline($doc, $r1Cells[3], $kepadaLines);

            $r2Cells = $this->directChildren($metaRows[2], 'w:tc');
            $this->setParagraphText($doc, $this->directChildren($r2Cells[2], 'w:p')[0], $lampiran);

            $r3Cells = $this->directChildren($metaRows[3], 'w:tc');
            $this->setParagraphText($doc, $this->directChildren($r3Cells[2], 'w:p')[0], $hal);

            // 2. Salam Pembuka -> body[10]
            $salam = trim((string) ($data['salam_pembuka'] ?? 'Dengan hormat,')) ?: 'Dengan hormat,';
            $this->setParagraphText($doc, $pSalam, $salam);

            // 3. Paragraf Isi Surat -> clone body[11] per baris paragraf
            $isiRaw = trim((string) ($data['isi_surat'] ?? ''));
            $isiParas = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $isiRaw)), fn ($v) => $v !== ''));
            if (empty($isiParas)) {
                $isiParas = ['Berdasarkan program kerja sekolah, bersama ini kami sampaikan pemberitahuan resmi kepada Bapak/Ibu.'];
            }
            /** @var DOMElement $isiProtoClone */
            $isiProtoClone = $pIsiProto->cloneNode(true);
            foreach ($isiParas as $paraText) {
                /** @var DOMElement $newP */
                $newP = $isiProtoClone->cloneNode(true);
                $this->setParagraphText($doc, $newP, $paraText);
                $body->insertBefore($newP, $pIsiProto);
            }
            $body->removeChild($pIsiProto);

            // 4. Rincian Jadwal Table (opsional) -> body[12]
            $rincianRows = $this->directChildren($tblRincian, 'w:tr');
            $rincianValues = [
                0 => trim((string) ($data['hari_tanggal_pemberitahuan'] ?? '')),
                1 => trim((string) ($data['waktu_pelaksanaan'] ?? '')),
                2 => trim((string) ($data['tempat_tujuan'] ?? '')),
                3 => trim((string) ($data['rincian_keterangan'] ?? '')),
            ];
            $keptRows = 0;
            foreach ($rincianValues as $idx => $val) {
                if (!isset($rincianRows[$idx])) {
                    continue;
                }
                $tr = $rincianRows[$idx];
                if ($val === '') {
                    $tblRincian->removeChild($tr);
                    continue;
                }
                $keptRows++;
                $cells = $this->directChildren($tr, 'w:tc');
                $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $val)), fn ($v) => $v !== ''));
                $this->setCellMultiline($doc, $cells[2], !empty($lines) ? $lines : [$val]);
            }
            if ($keptRows === 0) {
                $body->removeChild($tblRincian);
            }

            // 5. Paragraf Penutup -> body[13]
            $penutup = trim((string) ($data['penutup_pemberitahuan'] ?? ($data['penutup'] ?? '')));
            if ($penutup === '') {
                $penutup = 'Demikian pemberitahuan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu kami ucapkan terima kasih.';
            }
            $this->setParagraphText($doc, $pPenutup, $penutup);

            // 6. Signature Table -> body[15] (rows: 0=Jabatan, 1=Space/TTD, 2=Nama, 3=NIP)
            $rowsTtd = $this->directChildren($tblTtd, 'w:tr');
            $jabatanTtd = trim((string) ($data['jabatan_penandatangan'] ?? 'Kepala SLB Negeri Grobogan')) ?: 'Kepala SLB Negeri Grobogan';
            $namaTtd = trim((string) ($data['nama_penandatangan'] ?? 'Sudarni, S.Pd.')) ?: 'Sudarni, S.Pd.';
            $nipTtd = $this->formatNipWithPrefix($data['nip_penandatangan'] ?? '197303262007012008', true);

            $pJab = $this->directChildren($this->directChildren($rowsTtd[0], 'w:tc')[0], 'w:p')[0];
            $this->setParagraphText($doc, $pJab, $jabatanTtd);

            $pNama = $this->directChildren($this->directChildren($rowsTtd[2], 'w:tc')[0], 'w:p')[0];
            $this->setParagraphText($doc, $pNama, $namaTtd);

            $pNip = $this->directChildren($this->directChildren($rowsTtd[3], 'w:tc')[0], 'w:p')[0];
            $this->setParagraphText($doc, $pNip, $nipTtd);

            if ($sigPath !== null) {
                $pSig = $this->directChildren($this->directChildren($rowsTtd[1], 'w:tc')[0], 'w:p')[0];
                $this->appendSignatureToParagraph($doc, $pSig, 910006, 720000, 608400, 320000, -15000);
            }

            // 7. Tembusan (opsional) -> body[16..18]
            $tembusanRaw = trim((string) ($data['tembusan'] ?? ''));
            $tembusanLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $tembusanRaw)), fn ($v) => $v !== ''));
            if (empty($tembusanLines)) {
                $body->removeChild($pTembSpacer);
                $body->removeChild($pTembHead);
                $body->removeChild($pTembProto);
            } else {
                /** @var DOMElement $tembProtoClone */
                $tembProtoClone = $pTembProto->cloneNode(true);
                foreach ($tembusanLines as $idx => $ln) {
                    $lineText = preg_match('/^\d+\./', $ln) ? $ln : (($idx + 1) . '. ' . $ln);
                    /** @var DOMElement $newTembP */
                    $newTembP = $tembProtoClone->cloneNode(true);
                    $this->setParagraphText($doc, $newTembP, $lineText);
                    $body->insertBefore($newTembP, $pTembProto);
                }
                $body->removeChild($pTembProto);
            }
        }, $sigPath);

        return $outputPath;
    }
}
