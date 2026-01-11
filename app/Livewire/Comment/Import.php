<?php

namespace App\Livewire\Comment;

use App\Models\Comment;
use App\Models\SocialMedia;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class Import extends Component
{
    use WithFileUploads;

    public $file;
    public $textInput;
    public $socialMediaId;
    public $preview = [];
    public $importReady = false;
    public $importMode = 'file'; // 'file' or 'text'

    protected $rules = [
        'socialMediaId' => 'required|exists:social_media_232187,id_232187',
    ];

    public function updatedImportMode()
    {
        $this->reset(['file', 'textInput', 'preview', 'importReady']);
    }

    public function updatedTextInput()
    {
        $this->preview = [];
        $this->importReady = false;

        if (empty(trim($this->textInput))) {
            return;
        }

        try {
            $lines = explode("\n", $this->textInput);
            $comments = [];

            foreach ($lines as $line) {
                $line = trim($line);
                if (strlen($line) > 5) {
                    $comments[] = $line;
                }
            }

            $this->preview = array_slice($comments, 0, 1000);
            $this->importReady = count($this->preview) > 0;

            if ($this->importReady) {
                session()->flash('alert', [
                    'type' => 'success',
                    'message' => 'Berhasil!',
                    'detail' => 'Ditemukan ' . count($this->preview) . ' komentar. Silakan pilih media sosial dan klik Import.',
                ]);
            }

        } catch (Exception $e) {
            logger()->error('[Import] Error processing text', [
                'error' => $e->getMessage(),
            ]);

            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Error!',
                'detail' => $e->getMessage(),
            ]);
        }
    }

    public function updatedFile()
    {
        logger()->info('[Import] updatedFile triggered');

        // Reset preview
        $this->preview = [];
        $this->importReady = false;

        // Validasi file (ipynb, json, csv, txt)
        $this->validate([
            'file' => 'required|file|max:10240',
        ]);

        $extension = strtolower($this->file->getClientOriginalExtension());
        if (!in_array($extension, ['ipynb', 'json', 'csv', 'txt'])) {
            $this->addError('file', 'Format file harus .ipynb, .json, .csv, atau .txt');
            return;
        }

        try {
            // Baca file
            $content = file_get_contents($this->file->getRealPath());

            // Log info
            logger()->info('[Import] Processing file', [
                'name' => $this->file->getClientOriginalName(),
                'size' => strlen($content),
                'extension' => $extension,
            ]);

            $comments = [];

            if ($extension === 'csv' || $extension === 'txt') {
                $comments = $this->extractFromCsv($content);
            } else {
                // Parse JSON for ipynb/json
                $data = json_decode($content, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new Exception('File bukan format JSON yang valid: ' . json_last_error_msg());
                }

                // Extract comments berdasarkan format notebook/json
                $comments = $this->extractComments($data);
            }

            $this->preview = $comments;

            logger()->info('[Import] Extracted comments', [
                'count' => count($this->preview),
            ]);

            // Set ready jika ada data
            $this->importReady = count($this->preview) > 0;

            if (!$this->importReady) {
                session()->flash('alert', [
                    'type' => 'warning',
                    'message' => 'Tidak Ada Data!',
                    'detail' => 'Tidak ditemukan komentar dalam file.',
                ]);
            } else {
                session()->flash('alert', [
                    'type' => 'success',
                    'message' => 'Berhasil!',
                    'detail' => 'Ditemukan ' . count($this->preview) . ' komentar. Silakan pilih media sosial dan klik Import.',
                ]);
            }

        } catch (Exception $e) {
            logger()->error('[Import] Error processing file', [
                'error' => $e->getMessage(),
            ]);

            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Error!',
                'detail' => $e->getMessage(),
            ]);

            $this->reset('file');
        }
    }

    /**
     * Extract from CSV content
     */
    private function extractFromCsv($content)
    {
        $lines = explode("\n", $content);
        $comments = [];
        $header = null;
        $targetIndex = -1;

        // Identify separator (comma or semicolon)
        $firstLine = trim($lines[0] ?? '');
        $separator = strpos($firstLine, ';') !== false ? ';' : ',';

        foreach ($lines as $index => $line) {
            $line = trim($line);
            if (empty($line))
                continue;

            $columns = str_getcsv($line, $separator);

            if ($index === 0) {
                // Determine which column has the comment
                foreach ($columns as $idx => $col) {
                    $col = strtolower(trim($col));
                    if (in_array($col, ['comment', 'text', 'content', 'message', 'komentar', 'isi'])) {
                        $targetIndex = $idx;
                        break;
                    }
                }

                // If no header found, assume first column if only one column exists
                if ($targetIndex === -1 && count($columns) === 1) {
                    $targetIndex = 0;
                    if (strlen($columns[0]) > 10) {
                        $comments[] = $this->cleanComment($columns[0]);
                    }
                }
                continue;
            }

            if ($targetIndex !== -1 && isset($columns[$targetIndex])) {
                $cleaned = $this->cleanComment($columns[$targetIndex]);
                if ($cleaned) {
                    $comments[] = $cleaned;
                }
            } else {
                // Fallback: if single column CSV/txt w/o detected header
                if (count($columns) === 1) {
                    $cleaned = $this->cleanComment($columns[0]);
                    if ($cleaned) {
                        $comments[] = $cleaned;
                    }
                }
            }
        }

        return array_values(array_unique($comments));
    }

    /**
     * Extract comments dari berbagai format file
     */
    private function extractComments($data)
    {
        $comments = [];

        // Format 1: Jupyter Notebook dengan cells
        if (isset($data['cells']) && is_array($data['cells'])) {
            $comments = $this->extractFromNotebook($data);
        }

        // Format 2: Array of objects dengan field comment/text/content
        elseif (is_array($data) && !isset($data['cells'])) {
            // Check jika root adalah array of items
            $firstItem = reset($data);
            if (is_array($firstItem) && (isset($firstItem['comment']) || isset($firstItem['text']) || isset($firstItem['content']))) {
                foreach ($data as $item) {
                    $text = $item['comment'] ?? $item['text'] ?? $item['content'] ?? $item['message'] ?? null;
                    if ($text && strlen(trim($text)) > 5) {
                        $comments[] = trim($text);
                    }
                }
            }
        }

        // Remove duplicates dan limit
        $comments = array_values(array_unique($comments));
        return array_slice($comments, 0, 1000);
    }

    /**
     * Extract dari Jupyter Notebook cells
     */
    private function extractFromNotebook($data)
    {
        $comments = [];

        foreach ($data['cells'] as $cell) {
            // Cek output cells (hasil eksekusi)
            if (isset($cell['outputs']) && is_array($cell['outputs'])) {
                foreach ($cell['outputs'] as $output) {
                    // Format 1: output['data']['text/plain']
                    if (isset($output['data']['text/plain'])) {
                        $text = is_array($output['data']['text/plain'])
                            ? implode("\n", $output['data']['text/plain'])
                            : $output['data']['text/plain'];
                        $comments = array_merge($comments, $this->parseText($text));
                    }

                    // Format 2: output['text']
                    if (isset($output['text'])) {
                        $text = is_array($output['text'])
                            ? implode("\n", $output['text'])
                            : $output['text'];
                        $comments = array_merge($comments, $this->parseText($text));
                    }
                }
            }
        }

        return $comments;
    }

    /**
     * Parse text untuk extract komentar
     */
    private function parseText($text)
    {
        $comments = [];

        // Method 1: Extract dari quotes (single/double)
        if (preg_match_all('/["\']([^"\']{10,500})["\']/', $text, $matches)) {
            foreach ($matches[1] as $comment) {
                $cleaned = $this->cleanComment($comment);
                if ($cleaned) {
                    $comments[] = $cleaned;
                }
            }
        }

        // Method 2: Extract dari dataframe display (angka diikuti text)
        if (preg_match_all('/^\s*\d+\s+(.+)$/m', $text, $matches)) {
            foreach ($matches[1] as $comment) {
                $cleaned = $this->cleanComment($comment);
                if ($cleaned && !is_numeric($cleaned)) {
                    $comments[] = $cleaned;
                }
            }
        }

        // Method 3: Plain lines (jika belum dapat banyak data)
        if (count($comments) < 10) {
            $lines = explode("\n", $text);
            foreach ($lines as $line) {
                $cleaned = $this->cleanComment($line);
                // Skip headers, numbers, brackets
                if (
                    $cleaned &&
                    strlen($cleaned) > 10 &&
                    !preg_match('/^[\d\[\]]+$/', $cleaned) &&
                    !preg_match('/^(Name|dtype|Length|Index|comment|text)/i', $cleaned)
                ) {
                    $comments[] = $cleaned;
                }
            }
        }

        return $comments;
    }

    /**
     * Clean dan validate comment text
     */
    private function cleanComment($text)
    {
        $text = trim($text);

        // Skip jika terlalu pendek
        if (strlen($text) < 10) {
            return null;
        }

        // Skip jika hanya angka/symbol
        if (preg_match('/^[\d\s\[\]\{\}\(\)]+$/', $text)) {
            return null;
        }

        // Skip Python/library output messages
        $skipPatterns = [
            'Requirement already satisfied',
            'dist-packages',
            '/usr/local/lib/',
            'site-packages',
            'python3\.',
            'Collecting',
            'Installing',
            'Successfully installed',
            'Downloading',
            'Using cached',
            'Building wheel',
            'Preparing metadata',
            'from wordcloud',
            'from matplotlib',
            'from numpy',
            'from pandas',
            'import ',
            'def ',
            'class ',
            'return ',
            'if __name__',
            'preprocessor in',
            'wordcloud in',
            'matplotlib in',
            'numpy>=',
            'pillow in',
            'contourpy>=',
            'cycler>=',
            'fonttools>=',
            'kiwisolver>=',
            'packaging>=',
        ];

        foreach ($skipPatterns as $pattern) {
            if (stripos($text, $pattern) !== false) {
                return null;
            }
        }

        // Clean whitespace
        $text = preg_replace('/\s+/', ' ', $text);

        return $text;
    }

    /**
     * Import data ke database
     */
    public function import()
    {
        $this->validate();

        if (!$this->importReady || empty($this->preview)) {
            session()->flash('alert', [
                'type' => 'warning',
                'message' => 'Tidak Ada Data!',
                'detail' => 'Tidak ada data yang dapat diimport.',
            ]);
            return;
        }

        try {
            DB::beginTransaction();

            $imported = 0;

            foreach ($this->preview as $commentText) {
                // Analisis sentimen
                $sentiment = $this->analyzeSentiment($commentText);

                Comment::create([
                    'user_id_232187' => auth()->id(),
                    'social_media_id_232187' => $this->socialMediaId,
                    'comment_232187' => $commentText,
                    'status_232187' => $sentiment,
                ]);

                $imported++;
            }

            DB::commit();

            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil Import!',
                'detail' => "Berhasil mengimport {$imported} komentar.",
            ]);

            return redirect()->route('comment.index');

        } catch (Exception $e) {
            DB::rollBack();

            logger()->error('[Import] Failed to import', [
                'error' => $e->getMessage(),
            ]);

            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Gagal Import!',
                'detail' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Analisis sentimen menggunakan metode polarity-based (seperti TextBlob)
     */
    private function analyzeSentiment($text)
    {
        $text = strtolower($text);

        $positiveWords = [
            'bagus',
            'keren',
            'mantap',
            'hebat',
            'suka',
            'senang',
            'baik',
            'cantik',
            'indah',
            'lucu',
            'top',
            'terbaik',
            'sempurna',
            'luar biasa',
            'excellent',
            'amazing',
            'good',
            'great',
            'best',
            'love',
            'nice',
            'beautiful',
            'wonderful',
            'fantastic',
            'awesome',
            'perfect',
            'happy',
            'joss',
            'mantul',
            'kece',
            'gokil',
            'asik',
            'seru',
            'recommended',
            'recommended banget',
            'worth it',
            'puas',
            'memuaskan',
            'berkualitas',
            'oke',
            'kece badai',
            'juara'
        ];

        $negativeWords = [
            'jelek',
            'buruk',
            'tidak',
            'benci',
            'sedih',
            'marah',
            'anjing',
            'bodoh',
            'goblok',
            'kampret',
            'payah',
            'mengecewakan',
            'kecewa',
            'zonk',
            'bohong',
            'bad',
            'hate',
            'angry',
            'terrible',
            'worst',
            'poor',
            'disappointed',
            'fake',
            'scam',
            'awful',
            'horrible',
            'ugly',
            'boring',
            'busuk',
            'sampah',
            'rugi',
            'nyesel',
            'bego',
            'tolol',
            'ancur',
            'jelek banget',
            'gagal',
            'mengecewakan sekali',
            'tidak bagus',
            'tidak recommended',
            'tidak worth it'
        ];

        $positiveScore = 0;
        $negativeScore = 0;

        foreach ($positiveWords as $word) {
            if (strpos($text, $word) !== false) {
                $positiveScore++;
            }
        }

        foreach ($negativeWords as $word) {
            if (strpos($text, $word) !== false) {
                $negativeScore++;
            }
        }

        $polarity = $positiveScore - $negativeScore;

        if ($polarity > 0) {
            return 'positif';
        } elseif ($polarity < 0) {
            return 'negatif';
        }

        return 'netral';
    }

    public function render()
    {
        return view('livewire.comment.import', [
            'socialMediaList' => SocialMedia::all(),
        ]);
    }
}
