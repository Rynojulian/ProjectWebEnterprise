<?php
namespace App\Jobs;

use App\Models\Submission;
use App\Services\PlagiarismService;
use Smalot\PdfParser\Parser as PdfParser;
use PhpOffice\PhpWord\IOFactory as WordIO;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Storage;

class ProcessSubmission implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $submissionId;

    public function __construct($submissionId)
    {
        $this->submissionId = $submissionId;
    }

    public function handle()
    {
        $sub = Submission::find($this->submissionId);
        if (!$sub) return;
        $sub->status = 'processing';
        $sub->save();

        try {
            // extract text
            $path = storage_path('app/' . $sub->filename);
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $text = '';

            if (in_array($ext, ['txt'])) {
                $text = file_get_contents($path);
            } elseif (in_array($ext, ['pdf'])) {
                $parser = new PdfParser();
                $pdf = $parser->parseFile($path);
                $text = $pdf->getText();
            } elseif (in_array($ext, ['doc','docx','odt'])) {
                // phpword-based extraction
                $phpWord = WordIO::load($path);
                $text = '';
                foreach ($phpWord->getSections() as $section) {
                    $elements = $section->getElements();
                    foreach ($elements as $el) {
                        if (method_exists($el, 'getText')) {
                            $text .= ' ' . $el->getText();
                        }
                    }
                }
            } else {
                // unknown ext: try file_get_contents
                $text = @file_get_contents($path) ?: '';
            }

            $sub->text = substr($text, 0, 200000); // cap for safety
            $sub->save();

            // compare against other submissions
            $others = Submission::where('id','!=',$sub->id)->whereNotNull('text')->where('text','<>','')->get();
            $results = PlagiarismService::compareAgainstAll($sub->text, $others, 5);

            $sub->similarities = $results;
            $sub->max_similarity = count($results) ? max(array_column($results,'score')) : 0;
            $sub->status = 'done';
            $sub->save();
        } catch (\Throwable $e) {
            \Log::error('ProcessSubmission error: '.$e->getMessage());
            $sub->status = 'failed';
            $sub->save();
        }
    }
}
