<div>
    <x-slot name="title">Laporan Analisis Sentimen</x-slot>
    <x-slot name="pagePretitle">Laporan dan Ekspor Data</x-slot>
    <x-slot name="pageTitle">Laporan Analisis Sentimen</x-slot>

    <x-alert />

    {{-- Filter Card --}}
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">Filter Laporan</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <x-form.input wire:model.live="startDate" name="startDate" label="Tanggal Mulai" type="date" />
                </div>
                <div class="col-md-3">
                    <x-form.input wire:model.live="endDate" name="endDate" label="Tanggal Akhir" type="date" />
                </div>
                <div class="col-md-3">
                    <x-form.select wire:model.live="socialMediaId" name="socialMediaId" label="Media Sosial">
                        <option value="">Semua Media Sosial</option>
                        @foreach($socialMediaList as $sm)
                            <option value="{{ $sm->id_232187 }}">{{ strtoupper($sm->name_232187) }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="col-md-3">
                    <x-form.select wire:model.live="status" name="status" label="Status Sentimen">
                        <option value="">Semua Status</option>
                        <option value="positif">Positif</option>
                        <option value="negatif">Negatif</option>
                        <option value="netral">Netral</option>
                    </x-form.select>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics Card --}}
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Total Komentar</div>
                    </div>
                    <div class="h1 mb-0">{{ $statistics['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Positif</div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $statistics['positif'] }}</div>
                        <div class="me-auto">
                            <span class="badge bg-success">{{ $statistics['positif_percent'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Negatif</div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $statistics['negatif'] }}</div>
                        <div class="me-auto">
                            <span class="badge bg-danger">{{ $statistics['negatif_percent'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Netral</div>
                    </div>
                    <div class="d-flex align-items-baseline">
                        <div class="h1 mb-0 me-2">{{ $statistics['netral'] }}</div>
                        <div class="me-auto">
                            <span class="badge bg-primary">{{ $statistics['netral_percent'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0">Data Komentar</h3>
                    <p class="text-muted mb-0">Menampilkan {{ $comments->count() }} komentar</p>
                </div>
                <button 
                    type="button"
                    wire:click="downloadPDF" 
                    class="btn btn-danger" 
                    wire:loading.attr="disabled"
                    wire:target="downloadPDF"
                >
                    <i class="las la-file-pdf me-1" wire:loading.remove wire:target="downloadPDF"></i>
                    <span wire:loading.remove wire:target="downloadPDF">Download PDF</span>
                    <span wire:loading wire:target="downloadPDF">
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Generating PDF...
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Media Sosial</th>
                        <th>Komentar</th>
                        <th>Sentimen</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comments as $index => $comment)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($comment->created_at_232187)->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-blue-lt">
                                    {{ strtoupper($comment->social_media->name_232187 ?? '-') }}
                                </span>
                            </td>
                            <td>
                                <div style="max-width: 300px; white-space: normal;">
                                    {{ Str::limit($comment->comment_232187, 100) }}
                                </div>
                            </td>
                            <td>
                                <span @class([
                                    'badge',
                                    'bg-success' => $comment->status_232187 === 'positif',
                                    'bg-danger' => $comment->status_232187 === 'negatif',
                                    'bg-primary' => $comment->status_232187 === 'netral',
                                ])>
                                    {{ strtoupper($comment->status_232187) }}
                                </span>
                            </td>
                            <td>{{ $comment->user->username_232187 ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="empty py-5">
                                    <div class="empty-icon">
                                        <i class="las la-file-alt" style="font-size:50px;"></i>
                                    </div>
                                    <p class="empty-title">Tidak ada data</p>
                                    <p class="empty-subtitle text-muted">
                                        Tidak ada data komentar yang sesuai dengan filter yang dipilih.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('download-pdf-base64', (event) => {
                try {
                    console.log('PDF download event received', event);
                    
                    // Get data from event
                    const data = Array.isArray(event) ? event[0] : event;
                    const content = data.content;
                    const filename = data.filename;
                    
                    if (!content || !filename) {
                        throw new Error('Missing content or filename');
                    }
                    
                    // Convert base64 to blob
                    const byteCharacters = atob(content);
                    const byteNumbers = new Array(byteCharacters.length);
                    for (let i = 0; i < byteCharacters.length; i++) {
                        byteNumbers[i] = byteCharacters.charCodeAt(i);
                    }
                    const byteArray = new Uint8Array(byteNumbers);
                    const blob = new Blob([byteArray], { type: 'application/pdf' });
                    
                    // Create download link
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = filename;
                    link.style.display = 'none';
                    document.body.appendChild(link);
                    link.click();
                    
                    // Cleanup after short delay
                    setTimeout(() => {
                        window.URL.revokeObjectURL(url);
                        document.body.removeChild(link);
                    }, 100);
                    
                    console.log('PDF download successful');
                } catch (error) {
                    console.error('PDF download error:', error);
                    alert('Gagal download PDF: ' + error.message);
                }
            });
        });
    </script>
    @endpush
</div>