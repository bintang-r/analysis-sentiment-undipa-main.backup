<div>
    <x-slot name="title">Import Data Scraping</x-slot>
    <x-slot name="pagePretitle">Import data dari Jupyter Notebook</x-slot>
    <x-slot name="pageTitle">Import Data Scraping (.ipynb)</x-slot>

    <x-slot name="button">
        <x-datatable.button.back name="Kembali" :route="route('comment.index')" />
    </x-slot>

    <x-alert />

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Import Komentar</h3>
        </div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-12">
                    <label class="form-label">Mode Import</label>
                    <div class="form-selectgroup">
                        <label class="form-selectgroup-item">
                            <input type="radio" wire:model.live="importMode" value="file"
                                class="form-selectgroup-input">
                            <span class="form-selectgroup-label">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                </svg>
                                Upload File (.ipynb)
                            </span>
                        </label>
                        <label class="form-selectgroup-item">
                            <input type="radio" wire:model.live="importMode" value="text"
                                class="form-selectgroup-input">
                            <span class="form-selectgroup-label">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                    <path d="M13.5 6.5l4 4" />
                                </svg>
                                Input Manual (Per Baris)
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-6">
                    <x-form.select wire:model.lazy="socialMediaId" name="socialMediaId" label="Pilih Media Sosial"
                        required>
                        <option value="">- Pilih Media Sosial -</option>
                        @foreach($socialMediaList as $sm)
                            <option value="{{ $sm->id_232187 }}">{{ strtoupper($sm->name_232187) }}</option>
                        @endforeach
                    </x-form.select>
                </div>

                @if($importMode === 'file')
                    <div class="col-12 col-md-6">
                        <x-form.input wire:model.live="file" name="file" label="File (Jupyter Notebook / CSV)" type="file"
                            accept=".ipynb,.json,.csv,.txt" required />
                        <small class="text-muted">Format: .ipynb, .csv, .txt. Maksimal 10MB</small>
                    </div>
                @else
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label required">Komentar (Satu Komentar Per Baris)</label>
                            <textarea wire:model.lazy="textInput" class="form-control" rows="10"
                                placeholder="Masukkan komentar, satu komentar per baris. Contoh:&#10;Bagus banget projectnya&#10;Jelek nih hasilnya&#10;Biasa aja sih"></textarea>
                            <small class="text-muted">Setiap baris akan dianalisis sentimen secara otomatis</small>
                        </div>
                    </div>
                @endif
            </div>

            @if($importReady && !empty($preview))
                <div class="mt-4">
                    <div class="alert alert-info">
                        <h4 class="alert-title">Preview Data</h4>
                        <p>Ditemukan <strong>{{ count($preview) }}</strong> komentar yang siap diimport. Berikut preview 10
                            data pertama:</p>
                    </div>

                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Komentar</th>
                                        <th>Panjang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($preview, 0, 10) as $index => $comment)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ Str::limit($comment, 100) }}</td>
                                            <td>{{ strlen($comment) }} karakter</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card-footer">
            <div class="btn-list justify-content-end">
                <button type="button" wire:click="$set('{{ $importMode === 'file' ? 'file' : 'textInput' }}', null)"
                    class="btn">Reset</button>

                <button type="button" wire:click="import" class="btn btn-primary" @if(!$importReady) disabled @endif
                    wire:loading.attr="disabled" wire:target="import">
                    <span wire:loading.remove wire:target="import">
                        <i class="las la-upload me-1"></i>
                        Import Data ({{ count($preview) }})
                    </span>
                    <span wire:loading wire:target="import">
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Processing...
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Informasi Import</h3>
        </div>
        <div class="card-body">
            <h4>Format File yang Didukung:</h4>
            <ul>
                <li><strong>CSV / Excel (.csv)</strong>: Pastikan ada header kolom "comment", "text", atau "content"
                </li>
                <li>File Jupyter Notebook (.ipynb)</li>
                <li>File JSON yang berisi struktur notebook</li>
                <li>Maksimal ukuran file: 10MB</li>
            </ul>

            <h4 class="mt-3">Cara Import:</h4>
            <ol>
                <li>Pilih media sosial tujuan import</li>
                <li>Upload file (.ipynb atau .csv) yang berisi data</li>
                <li>System akan otomatis mengekstrak komentar</li>
                <li>Preview data akan ditampilkan jika berhasil dibaca</li>
                <li>Klik tombol "Import Data" untuk menyimpan ke database</li>
            </ol>

            <div class="alert alert-warning mt-3">
                <h4 class="alert-title">Catatan Penting:</h4>
                <ul class="mb-0">
                    <li>Data akan dianalisis sentimen secara otomatis menggunakan analisis kata kunci sederhana</li>
                    <li>Pastikan file CSV dipisahkan dengan koma (,) atau titik koma (;)</li>
                    <li>Duplikasi akan otomatis dihindari berdasarkan isi komentar yang sama</li>
                </ul>
            </div>
        </div>
    </div>
</div>