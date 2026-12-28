<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $quizzes = $request->user()->quizzes()
            ->with(['periode', 'prodi', 'matakuliah'])
            ->withCount(['questions', 'attempts'])
            ->latest()
            ->get();

        return view('dosen.dashboard', compact('quizzes'));
    }

    public function backupAll(Request $request)
    {
        $quizzes = $request->user()->quizzes()
            ->with(['questions.options', 'attempts.mahasiswa', 'attempts.answers'])
            ->withCount('questions')
            ->latest()
            ->get();

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A5F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $cellBorder = ['borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]];

        // ── Sheet 1: Ringkasan Nilai ──
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle('Ringkasan Nilai');

        $headers = ['No', 'Kuis', 'Kode', 'NIM', 'Nama', 'Skor', 'Total Soal', 'Nilai', 'Mulai', 'Selesai'];
        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '1', $h);
            $sheet->getStyle($col . '1')->applyFromArray($headerStyle);
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $row = 2;
        $no = 1;
        foreach ($quizzes as $quiz) {
            foreach ($quiz->attempts as $attempt) {
                $mhs = $attempt->mahasiswa;
                $nilai = $attempt->total_questions > 0
                    ? round(($attempt->score / $attempt->total_questions) * 100, 1)
                    : 0;

                $sheet->setCellValue("A{$row}", $no++);
                $sheet->setCellValue("B{$row}", $quiz->title);
                $sheet->setCellValue("C{$row}", $quiz->code);
                $sheet->setCellValue("D{$row}", $mhs->nim ?? '-');
                $sheet->setCellValue("E{$row}", $mhs->name ?? '-');
                $sheet->setCellValue("F{$row}", $attempt->score);
                $sheet->setCellValue("G{$row}", $attempt->total_questions);
                $sheet->setCellValue("H{$row}", $nilai);
                $sheet->setCellValue("I{$row}", $attempt->started_at?->format('d/m/Y H:i'));
                $sheet->setCellValue("J{$row}", $attempt->completed_at?->format('d/m/Y H:i'));
                $sheet->getStyle("A{$row}:J{$row}")->applyFromArray($cellBorder);
                $row++;
            }
        }

        // ── Sheet per kuis: detail jawaban ──
        foreach ($quizzes as $qIdx => $quiz) {
            if ($quiz->attempts->isEmpty()) continue;

            $sheetName = mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]+/', '', $quiz->code . ' ' . $quiz->title), 0, 31);
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle($sheetName);

            $questions = $quiz->questions->sortBy('order')->values();
            $questionMap = $questions->keyBy('id');

            $colHeaders = ['No', 'NIM', 'Nama'];
            foreach ($questions as $qi => $q) {
                $colHeaders[] = 'S' . ($qi + 1);
            }
            $colHeaders[] = 'Benar';
            $colHeaders[] = 'Salah';
            $colHeaders[] = 'Nilai';

            foreach ($colHeaders as $i => $h) {
                $col = $this->colLetter($i);
                $sheet->setCellValue($col . '1', $h);
                $sheet->getStyle($col . '1')->applyFromArray($headerStyle);
            }

            // Baris 2: teks soal (ringkas)
            foreach ($questions as $qi => $q) {
                $col = $this->colLetter($qi + 3);
                $sheet->setCellValue($col . '2', mb_substr($q->question_text, 0, 40));
                $sheet->getStyle($col . '2')->applyFromArray([
                    'font' => ['size' => 8, 'italic' => true],
                    'alignment' => ['wrapText' => true],
                ]);
                $sheet->getColumnDimension($col)->setWidth(6);
            }
            $sheet->getColumnDimension('A')->setWidth(5);
            $sheet->getColumnDimension('B')->setAutoSize(true);
            $sheet->getColumnDimension('C')->setAutoSize(true);

            $row = 3;
            $no = 1;
            foreach ($quiz->attempts as $attempt) {
                $mhs = $attempt->mahasiswa;
                $answersMap = $attempt->answers->keyBy('question_id');

                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $mhs->nim ?? '-');
                $sheet->setCellValue('C' . $row, $mhs->name ?? '-');

                $benar = 0;
                $salah = 0;
                foreach ($questions as $qi => $q) {
                    $col = $this->colLetter($qi + 3);
                    $answer = $answersMap->get($q->id);

                    if ($answer) {
                        $selectedOption = $q->options->firstWhere('id', $answer->option_id);
                        $letter = $selectedOption ? $this->optionLetter($q->options, $selectedOption) : '-';
                        $sheet->setCellValue($col . $row, $letter);

                        if ($answer->is_correct) {
                            $benar++;
                            $sheet->getStyle($col . $row)->applyFromArray([
                                'font' => ['color' => ['rgb' => '166534']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCFCE7']],
                            ]);
                        } else {
                            $salah++;
                            $sheet->getStyle($col . $row)->applyFromArray([
                                'font' => ['color' => ['rgb' => '991B1B']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                            ]);
                        }
                    } else {
                        $sheet->setCellValue($col . $row, '-');
                    }
                    $sheet->getStyle($col . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $totalCol = count($questions);
                $colBenar = $this->colLetter($totalCol + 3);
                $colSalah = $this->colLetter($totalCol + 4);
                $colNilai = $this->colLetter($totalCol + 5);

                $sheet->setCellValue($colBenar . $row, $benar);
                $sheet->setCellValue($colSalah . $row, $salah);
                $nilai = $questions->count() > 0 ? round(($benar / $questions->count()) * 100, 1) : 0;
                $sheet->setCellValue($colNilai . $row, $nilai);

                $sheet->getStyle($colBenar . $row)->applyFromArray($cellBorder);
                $sheet->getStyle($colSalah . $row)->applyFromArray($cellBorder);
                $sheet->getStyle($colNilai . $row)->applyFromArray($cellBorder);
                $sheet->getStyle($colNilai . $row)->getFont()->setBold(true);

                $row++;
            }

            // Baris kunci jawaban
            $sheet->setCellValue('C' . $row, 'KUNCI');
            $sheet->getStyle('C' . $row)->getFont()->setBold(true);
            foreach ($questions as $qi => $q) {
                $col = $this->colLetter($qi + 3);
                $correct = $q->options->firstWhere('is_correct', true);
                $letter = $correct ? $this->optionLetter($q->options, $correct) : '-';
                $sheet->setCellValue($col . $row, $letter);
                $sheet->getStyle($col . $row)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '1E3A5F']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
            }
        }

        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'Backup_Kuis_' . now()->format('Y-m-d_His') . '.xlsx';
        $temp = tempnam(sys_get_temp_dir(), 'quiz');
        $writer = new Xlsx($spreadsheet);
        $writer->save($temp);

        return response()->download($temp, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(65 + ($index % 26)) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }

    private function optionLetter($options, $selected): string
    {
        $i = 0;
        foreach ($options as $opt) {
            if ($opt->id === $selected->id) return chr(65 + $i);
            $i++;
        }
        return '?';
    }
}
