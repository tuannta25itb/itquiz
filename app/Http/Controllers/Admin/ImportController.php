<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\QuestionImport;

class ImportController extends Controller
{
    public function form()
    {
        return view('admin.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        // Bỏ ký tự BOM đầu file (Excel hay thêm vào khi lưu UTF-8)
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        fgetcsv($handle); // bỏ dòng tiêu đề

        $subjects = Subject::pluck('id', 'slug'); // [slug => id]
        $letters  = ['A' => 0, 'B' => 1, 'C' => 2, 'D' => 3];
        $valid    = [];
        $errors   = [];
        $line     = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $line++;

            if (count($row) === 1 && trim($row[0]) === '') {
                continue; // dòng trống
            }

            if (count($row) < 8) {
                $errors[] = "Dòng $line: thiếu cột.";
                continue;
            }

            [$slug, $content, $a, $b, $c, $d, $correct, $difficulty] = array_map('trim', array_slice($row, 0, 8));
            $explanation = trim($row[8] ?? '');
            $correct     = strtoupper($correct);

            if (!isset($subjects[$slug])) {
                $errors[] = "Dòng $line: không có môn '$slug'.";
            } elseif ($content === '' || in_array('', [$a, $b, $c, $d], true)) {
                $errors[] = "Dòng $line: thiếu nội dung câu hỏi hoặc đáp án.";
            } elseif (!isset($letters[$correct])) {
                $errors[] = "Dòng $line: đáp án đúng phải là A, B, C hoặc D.";
            } elseif (!in_array($difficulty, ['easy', 'medium', 'hard'], true)) {
                $errors[] = "Dòng $line: độ khó phải là easy, medium hoặc hard.";
            } else {
                $valid[] = [
                    'subject_id'  => $subjects[$slug],
                    'content'     => $content,
                    'difficulty'  => $difficulty,
                    'explanation' => $explanation ?: null,
                    'options'     => [$a, $b, $c, $d],
                    'correct'     => $letters[$correct],
                ];
            }
        }

        fclose($handle);

        // Chỉ nhập khi KHÔNG có dòng lỗi nào: tất cả hoặc không gì cả
        if ($errors) {
            return back()->withErrors($errors);
        }

        $filename = $request->file('file')->getClientOriginalName();

DB::transaction(function () use ($valid, $filename) {
    $batch = QuestionImport::create([
        'filename'       => $filename,
        'question_count' => count($valid),
        'imported_by'    => auth()->id(),
    ]);

    foreach ($valid as $item) {
        $question = Question::create([
            'subject_id'  => $item['subject_id'],
            'import_id'   => $batch->id,
            'content'     => $item['content'],
            'difficulty'  => $item['difficulty'],
            'explanation' => $item['explanation'],
        ]);

        foreach ($item['options'] as $i => $text) {
            $question->options()->create([
                'content'    => $text,
                'is_correct' => $i === $item['correct'],
            ]);
        }
    }
});

       return redirect()->route('admin.imports.index')
    ->with('success', 'Đã nhập ' . count($valid) . ' câu hỏi. Nếu nhập nhầm, bạn có thể xóa cả đợt này ở trang "Lịch sử nhập CSV".');
    }
}