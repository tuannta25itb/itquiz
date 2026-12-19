<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionImport;
use App\Models\AttemptAnswer;
use Illuminate\Support\Facades\DB;

class QuestionImportController extends Controller
{
    public function index()
    {
        $imports = QuestionImport::with('importer')
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        // Số lượt đã có người làm các câu của từng đợt (để cảnh báo trước khi xóa)
        $answered = AttemptAnswer::join('questions', 'questions.id', '=', 'attempt_answers.question_id')
            ->whereIn('questions.import_id', $imports->pluck('id'))
            ->selectRaw('questions.import_id as iid, COUNT(*) as c')
            ->groupBy('questions.import_id')
            ->pluck('c', 'iid');

        return view('admin.imports.index', compact('imports', 'answered'));
    }

    public function show(QuestionImport $import)
    {
        $questions = $import->questions()->with('subject')->orderBy('id')->paginate(20);

        return view('admin.imports.show', compact('import', 'questions'));
    }

    public function destroy(QuestionImport $import)
    {
        $count = DB::transaction(function () use ($import) {
            $n = Question::where('import_id', $import->id)->count();

            // Xóa câu hỏi: đáp án và câu trả lời trong lịch sử xóa theo (cascade)
            Question::where('import_id', $import->id)->delete();
            $import->delete();

            return $n;
        });

        return redirect()->route('admin.imports.index')
            ->with('success', "Đã xóa đợt nhập \"{$import->filename}\" cùng {$count} câu hỏi.");
    }
}