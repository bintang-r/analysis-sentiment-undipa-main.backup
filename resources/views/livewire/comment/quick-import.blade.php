<div>
    <x-slot name="title">Quick Import dari Path</x-slot>
    <x-slot name="pagePretitle">Import langsung dari file path</x-slot>
    <x-slot name="pageTitle">Quick Import Notebook</x-slot>

    <x-slot name="button">
        <x-datatable.button.back name="Kembali" :route="route('comment.index')" />
    </x-slot>

    <x-alert />

    <form class="card" wire:submit.prevent="import" autocomplete="off">
        <div class="card-header">
            <h3 class="card-title">Load File dari Path</h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <x-form.input 
                        wire:model="notebookPath" 
                        name="notebookPath" 
                        label="Full Path File Notebook" 
                        type="text"
                        placeholder="Contoh: c:\Users\YourName\Downloads\file.ipynb"
                        required 
                    />
                    <small class="text-muted">
                        Default: c:\Users\Rui Arata\Downloads\Analysis_Comment_Project_X_Tiktok.ipynb
                    </small>
                </div>

                <div class="col-12 col-md-6 mt-3">
                    <x-form.select wire:model="socialMediaId" name="socialMediaId" label="Pilih Media Sosial" required>
                        <option value="">- Pilih Media Sosial -</option>
                        @foreach($socialMediaList as $sm)
                            <option value="{{ $sm->id_232187 }}">{{ strtoupper($sm->name_232187) }}</option>
                        @endforeach
                    </x-form.select>
                </div>

                <div class="col-12 col-md-6 mt-3">
                    <label class="form-label">&nbsp;</label>
                    <button 
                        type="button" 
                        wire:click="loadFromPath" 
                        class="btn btn-primary w-100"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="loadFromPath">
                            <i class="las la-folder-open me-1"></i>
                            Load File
                        </span>
                        <span wire:loading wire:target="loadFromPath">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Loading...
                        </span>
                    </button>
                </div>
            </div>

            @if($importReady && !empty($preview))
                <div class="mt-4">
                    <div class="alert alert-success">
                        <h4 class="alert-title">✅ File Berhasil Dibaca!</h4>
                        <p>Ditemukan <strong>{{ count($preview) }}</strong> komentar yang siap diimport.</p>
                        <p>Preview 20 data pertama:</p>
                    </div>

                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Komentar</th>
                                        <th>Panjang</th>
                                        <th>Preview Sentimen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($preview, 0, 20) as $index => $comment)
                                        @php
                                            $sentiment = strtolower($comment);
                                            $isPositive = strpos($sentiment, 'bagus') !== false || 
                                                         strpos($sentiment, 'keren') !== false || 
                                                         strpos($sentiment, 'mantap') !== false ||
                                                         strpos($sentiment, 'lucu') !== false;
                                            $isNegative = strpos($sentiment, 'jelek') !== false || 
                                                         strpos($sentiment, 'buruk') !== false || 
                                                         strpos($sentiment, 'tidak') !== false;
                                            
                                            if ($isPositive && !$isNegative) {
                                                $previewSentiment = 'positif';
                                                $badgeClass = 'bg-success';
                                            } elseif ($isNegative && !$isPositive) {
                                                $previewSentiment = 'negatif';
                                                $badgeClass = 'bg-danger';
                                            } else {
                                                $previewSentiment = 'netral';
                                                $badgeClass = 'bg-primary';
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ Str::limit($comment, 150) }}</td>
                                            <td>{{ strlen($comment) }} char</td>
                                            <td>
                                                <span class="badge {{ $badgeClass }}">
                                                    {{ strtoupper($previewSentiment) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if(count($preview) > 20)
                        <div class="alert alert-info mt-2">
                            <i class="las la-info-circle me-1"></i>
                            Menampilkan 20 dari {{ count($preview) }} data. Semua data akan diimport.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="card-footer">
            <div class="btn-list justify-content-end">
                <button type="button" wire:click="$set('preview', [])" class="btn">Reset</button>
                
                <button 
                    type="submit" 
                    class="btn btn-success"
                    @if(!$importReady) disabled @endif
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>
                        <i class="las la-database me-1"></i>
                        Import ke Database ({{ count($preview) }})
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Importing...
                    </span>
                </button>
            </div>
        </div>
    </form>

    {{-- Info Card --}}
    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">📌 Cara Menggunakan Quick Import</h3>
        </div>
        <div class="card-body">
            <ol>
                <li>Masukkan full path file notebook Anda (default sudah terisi)</li>
                <li>Pilih media sosial tujuan (TikTok, Instagram, Twitter, dll)</li>
                <li>Klik tombol <strong>"Load File"</strong></li>
                <li>System akan membaca file dan menampilkan preview data</li>
                <li>Review data yang akan diimport</li>
                <li>Klik <strong>"Import ke Database"</strong> untuk menyimpan</li>
            </ol>

            <div class="alert alert-info mt-3">
                <h4 class="alert-title">💡 Tips:</h4>
                <ul class="mb-0">
                    <li>Pastikan path file benar dan file ada di lokasi tersebut</li>
                    <li>File harus berformat .ipynb (Jupyter Notebook)</li>
                    <li>System akan otomatis menganalisis sentimen setiap komentar</li>
                    <li>Duplikasi otomatis dihindari</li>
                    <li>File Anda saat ini: <code>{{ $notebookPath }}</code></li>
                </ul>
            </div>

            <div class="alert alert-warning mt-2">
                <h4 class="alert-title">⚠️ Catatan:</h4>
                <ul class="mb-0">
                    <li>Import data besar mungkin membutuhkan waktu beberapa detik</li>
                    <li>Jangan close browser saat proses import</li>
                    <li>Cek data di menu "Data Komentar" setelah import selesai</li>
                </ul>
            </div>
        </div>
    </div>
</div>
