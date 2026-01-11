<?php

namespace App\Livewire\Report;

use App\Models\Comment;
use App\Models\SocialMedia;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Livewire\Component;

class Index extends Component
{
    public $startDate;
    public $endDate;
    public $socialMediaId;
    public $status;

    public function mount()
    {
        $this->startDate = now()->subMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function getFilteredData()
    {
        $query = Comment::query()
            ->with(['user', 'social_media'])
            ->whereBetween('created_at_232187', [
                $this->startDate . ' 00:00:00', 
                $this->endDate . ' 23:59:59'
            ]);

        if ($this->socialMediaId) {
            $query->where('social_media_id_232187', $this->socialMediaId);
        }

        if ($this->status) {
            $query->where('status_232187', $this->status);
        }

        return $query->orderBy('created_at_232187', 'desc')->get();
    }

    public function getStatistics()
    {
        $data = $this->getFilteredData();
        
        return [
            'total' => $data->count(),
            'positif' => $data->where('status_232187', 'positif')->count(),
            'negatif' => $data->where('status_232187', 'negatif')->count(),
            'netral' => $data->where('status_232187', 'netral')->count(),
            'positif_percent' => $data->count() > 0 ? round(($data->where('status_232187', 'positif')->count() / $data->count()) * 100, 1) : 0,
            'negatif_percent' => $data->count() > 0 ? round(($data->where('status_232187', 'negatif')->count() / $data->count()) * 100, 1) : 0,
            'netral_percent' => $data->count() > 0 ? round(($data->where('status_232187', 'netral')->count() / $data->count()) * 100, 1) : 0,
        ];
    }

    public function downloadPDF()
    {
        try {
            $comments = $this->getFilteredData();
            $statistics = $this->getStatistics();
            $socialMedia = $this->socialMediaId ? SocialMedia::find($this->socialMediaId) : null;

            $pdf = Pdf::loadView('livewire.report.pdf', [
                'comments' => $comments,
                'statistics' => $statistics,
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'socialMedia' => $socialMedia,
                'status' => $this->status,
            ]);

            $filename = 'laporan-sentimen-' . now()->format('Y-m-d-His') . '.pdf';
            
            // Save ke temporary file
            $tempPath = storage_path('app/temp/' . $filename);
            if (!file_exists(dirname($tempPath))) {
                mkdir(dirname($tempPath), 0755, true);
            }
            $pdf->save($tempPath);
            
            // Dispatch event dengan base64 untuk direct download
            $pdfContent = base64_encode(file_get_contents($tempPath));
            
            // Hapus temp file
            unlink($tempPath);
            
            // Dispatch ke browser
            $this->dispatch('download-pdf-base64', [
                'filename' => $filename,
                'content' => $pdfContent
            ]);
            
        } catch (Exception $e) {
            logger()->error('[Report] PDF generation failed', ['error' => $e->getMessage()]);
            
            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Gagal Generate PDF!',
                'detail' => $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        return view('livewire.report.index', [
            'comments' => $this->getFilteredData(),
            'statistics' => $this->getStatistics(),
            'socialMediaList' => SocialMedia::all(),
        ]);
    }
}
