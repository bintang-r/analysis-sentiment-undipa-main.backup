<?php

namespace App\Livewire\Comment;

use App\Models\Comment;
use App\Models\SocialMedia;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class QuickImport extends Component
{
    public $notebookPath;
    public $socialMediaId;
    public $preview = [];
    public $importReady = false;

    public function mount()
    {
        // Default path dari file yang user berikan
        $this->notebookPath = 'c:\Users\Rui Arata\Downloads\Analysis_Comment_Project_X_Tiktok.ipynb';
    }

    public function loadFromPath()
    {
        $this->validate([
            'notebookPath' => 'required|string',
            'socialMediaId' => 'required|exists:social_media_232187,id_232187',
        ]);

        try {
            if (!file_exists($this->notebookPath)) {
                session()->flash('alert', [
                    'type' => 'danger',
                    'message' => 'File Tidak Ditemukan!',
                    'detail' => 'Path file tidak valid atau file tidak ada.',
                ]);
                return;
            }

            $content = file_get_contents($this->notebookPath);
            $data = json_decode($content, true);

            if (!$data || !isset($data['cells'])) {
                session()->flash('alert', [
                    'type' => 'danger',
                    'message' => 'Format File Tidak Valid!',
                    'detail' => 'File yang diload bukan format Jupyter Notebook yang valid.',
                ]);
                return;
            }

            $this->preview = $this->extractCommentsFromNotebook($data);
            $this->importReady = count($this->preview) > 0;

            if (!$this->importReady) {
                session()->flash('alert', [
                    'type' => 'warning',
                    'message' => 'Tidak Ada Data!',
                    'detail' => 'Tidak ditemukan data komentar dalam file notebook.',
                ]);
            } else {
                session()->flash('alert', [
                    'type' => 'success',
                    'message' => 'File Berhasil Dibaca!',
                    'detail' => 'Ditemukan ' . count($this->preview) . ' komentar.',
                ]);
            }

        } catch (Exception $e) {
            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Error!',
                'detail' => 'Gagal membaca file: ' . $e->getMessage(),
            ]);
        }
    }

    private function extractCommentsFromNotebook($data)
    {
        $comments = [];
        
        foreach ($data['cells'] as $cell) {
            // Cek cell yang berisi data DataFrame atau list
            if ($cell['cell_type'] === 'code') {
                $source = is_array($cell['source']) ? implode('', $cell['source']) : $cell['source'];
                
                // Cari cell yang contains 'full_text' atau 'df'
                if (strpos($source, 'full_text') !== false || strpos($source, 'df') !== false) {
                    // Cek output
                    if (isset($cell['outputs']) && !empty($cell['outputs'])) {
                        foreach ($cell['outputs'] as $output) {
                            if (isset($output['data']['text/plain'])) {
                                $outputText = is_array($output['data']['text/plain']) 
                                    ? implode('', $output['data']['text/plain']) 
                                    : $output['data']['text/plain'];
                                
                                // Parse output
                                $parsed = $this->parseOutput($outputText);
                                $comments = array_merge($comments, $parsed);
                            }
                            
                            // Juga cek jika ada output text
                            if (isset($output['text'])) {
                                $outputText = is_array($output['text']) 
                                    ? implode('', $output['text']) 
                                    : $output['text'];
                                
                                $parsed = $this->parseOutput($outputText);
                                $comments = array_merge($comments, $parsed);
                            }
                        }
                    }
                }
            }
        }

        return array_values(array_unique($comments));
    }

    private function parseOutput($text)
    {
        $comments = [];
        
        // Method 1: Parse dari string list Python
        if (preg_match_all('/"([^"]{10,})"/', $text, $matches)) {
            foreach ($matches[1] as $comment) {
                $cleaned = trim($comment);
                if (strlen($cleaned) >= 10 && !$this->isMetadata($cleaned)) {
                    $comments[] = $cleaned;
                }
            }
        }
        
        // Method 2: Parse dari dataframe output
        if (preg_match_all('/\d+\s+(.{10,})(?=\n\d+|\n\[|$)/s', $text, $matches)) {
            foreach ($matches[1] as $comment) {
                $cleaned = trim(preg_replace('/\s+/', ' ', $comment));
                if (strlen($cleaned) >= 10 && !$this->isMetadata($cleaned)) {
                    $comments[] = $cleaned;
                }
            }
        }
        
        // Method 3: Parse baris per baris
        $lines = explode("\n", $text);
        foreach ($lines as $line) {
            $cleaned = trim($line);
            // Filter baris yang panjang dan bukan metadata
            if (strlen($cleaned) >= 20 && 
                !preg_match('/^[\d\s\[\]]+$/', $cleaned) &&
                !$this->isMetadata($cleaned)) {
                $comments[] = $cleaned;
            }
        }

        return array_unique($comments);
    }

    private function isMetadata($text)
    {
        // Filter metadata atau output yang bukan komentar
        $metadataPatterns = [
            '/^Name:/',
            '/^dtype:/',
            '/^Length:/',
            '/^\d+\s+rows/',
            '/^</',
            '/^\[/',
            '/^pandas/',
            '/^DataFrame/',
        ];

        foreach ($metadataPatterns as $pattern) {
            if (preg_match($pattern, $text)) {
                return true;
            }
        }

        return false;
    }

    public function import()
    {
        $this->validate([
            'socialMediaId' => 'required|exists:social_media_232187,id_232187',
        ]);

        if (!$this->importReady || empty($this->preview)) {
            session()->flash('alert', [
                'type' => 'warning',
                'message' => 'Tidak Ada Data!',
                'detail' => 'Load file terlebih dahulu sebelum import.',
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

            logger()->error('[quick-import] Gagal import', [$e->getMessage()]);

            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Gagal Import!',
                'detail' => $e->getMessage(),
            ]);
        }
    }

    private function analyzeSentiment($text)
    {
        $text = strtolower($text);
        
        $positiveWords = ['bagus', 'keren', 'mantap', 'hebat', 'suka', 'senang', 'baik', 
                          'cantik', 'indah', 'lucu', 'top', 'amazing', 'love', 'good', 
                          'great', 'excellent', 'perfect', 'best', 'wonderful'];
        
        $negativeWords = ['jelek', 'buruk', 'tidak', 'benci', 'sedih', 'marah', 'anjing', 
                          'bodoh', 'goblok', 'bad', 'hate', 'worst', 'terrible', 'awful', 
                          'poor', 'disappointed'];
        
        $positiveCount = 0;
        $negativeCount = 0;
        
        foreach ($positiveWords as $word) {
            if (strpos($text, $word) !== false) {
                $positiveCount++;
            }
        }
        
        foreach ($negativeWords as $word) {
            if (strpos($text, $word) !== false) {
                $negativeCount++;
            }
        }
        
        if ($positiveCount > $negativeCount) {
            return 'positif';
        } elseif ($negativeCount > $positiveCount) {
            return 'negatif';
        } else {
            return 'netral';
        }
    }

    public function render()
    {
        return view('livewire.comment.quick-import', [
            'socialMediaList' => SocialMedia::all(),
        ]);
    }
}
