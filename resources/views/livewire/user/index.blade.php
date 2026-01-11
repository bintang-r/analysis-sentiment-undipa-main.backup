    <div>
    <x-slot name="title">Pengguna Aplikasi</x-slot>

    <x-slot name="pageTitle">Pengguna Aplikasi</x-slot>

    <x-slot name="pagePretitle">Kelola Data Pengguna Aplikasi</x-slot>

    <x-slot name="button">
        <x-datatable.button.add name="Tambah Pengguna" :route="route('user.create')" />
    </x-slot>

    <x-alert />

    <x-modal.delete-confirmation />

    <div class="row mb-3 align-items-center justify-content-between">
        <div class="col-12 col-lg-8 d-flex align-self-center">
            <div>
                <x-datatable.search placeholder="Cari nama pengguna..." />
            </div>
        </div>
        <div class="col-auto ms-auto d-flex mt-lg-0 mt-3">
            <x-datatable.items-per-page />

            <x-datatable.bulk.dropdown>
                <div class="dropdown-menu dropdown-menu-end datatable-dropdown">
                    <button data-bs-toggle="modal" data-bs-target="#delete-confirmation" class="dropdown-item"
                        type="button">
                        <i class="las la-trash me-3"></i>

                        <span>Hapus</span>
                    </button>
                </div>
            </x-datatable.bulk.dropdown>

            <button wire:click="muatUlang" class="btn py-1 ms-2"><span class="las la-redo-alt fs-1"></span></button>
        </div>
    </div>

    <div wire:poll.30000ms class="card" wire:loading.class.delay="card-loading" wire:offline.class="card-loading">
        <div class="table-responsive mb-0">
            <table class="table card-table table-bordered datatable">
                <thead>
                    <tr>
                        <th class="w-1">
                            <x-datatable.bulk.check wire:model.lazy="selectPage" />
                        </th>

                        <th>
                            <x-datatable.column-sort name="Nama Pengguna" wire:click="sortBy('username')"
                                :direction="$sorts['username'] ?? null" />
                        </th>

                        <th>
                            <x-datatable.column-sort name="Level" wire:click="sortBy('role_232187')" :direction="$sorts['role_232187'] ?? null" />
                        </th>

                        <th>
                            <x-datatable.column-sort name="Email" wire:click="sortBy('email_232187')" :direction="$sorts['email_232187'] ?? null" />
                        </th>

                        <th>
                            <x-datatable.column-sort name="Status" wire:click="sortBy('email_verified_at_232187')"
                                :direction="$sorts['email_verified_at_232187'] ?? null" />
                        </th>

                        <th style="width: 10px"></th>
                    </tr>
                </thead>

                <tbody>
                    @if ($selectPage)
                        <tr>
                            <td colspan="10" class="bg-blue-lt rounded-0">
                                @if (!$selectAll)
                                    <div class="text-blue">
                                        <span>Anda telah memilih <strong>{{ $this->rows->total() }}</strong> pengguna,
                                            apakah
                                            Anda mau memilih semua <strong>{{ $this->rows->total() }}</strong>
                                            pengguna?</span>

                                        <button wire:click="selectedAll" class="btn btn-sm ms-2">
                                            Pilih Semua Data Pengguna
                                        </button>
                                    </div>
                                @else
                                    <span class="text-pink">Anda sekarang memilih semua
                                        <strong>{{ count($this->selected) }}</strong> pengguna.
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endif

                    @forelse ($this->rows as $row)
                        <tr wire:key="row-{{ $row->id_232187 }}">
                            <td>
                                <x-datatable.bulk.check wire:model.lazy="selected" value="{{ $row->id_232187 }}" />
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm px-3 me-3"
                                        style="background-image: url({{ $row->avatarUrl() }})"></span>

                                    @if (is_online($row->id_232187))
                                        <span class="badge bg-success me-1"></span>
                                    @else
                                        <span class="badge bg-secondary me-1" title="{{ $row->last_seen_time_232187 }}"></span>
                                    @endif

                                    <span>{{ $row->username_232187 }}</span>
                                </div>
                            </td>

                            <td>
                                <span @class([
                                    'badge',
                                    'bg-orange' => $row->role_232187 == 'user',
                                    'bg-lime' => $row->role_232187 == 'admin',
                                    'bg-green' => $row->role_232187 == 'superadmin',
                                    'bg-blue' => $row->role_232187 == 'developer',
                                ])>{{ $row->role_232187 }}</span>
                            </td>

                            <td>{{ $row->email_232187 ?? '-' }}</td>

                            <td style="width: 90px" class="px-4">
                                @if (auth()->user()->role == 'developer')
                                    <button wire:click="changeStatus({{ $row->id }})"
                                        class="btn btn-{{ $row->email_verified_at_232187 ? 'green' : 'dark' }}"
                                        type="button">
                                        {{ $row->email_verified_at_232187 ? 'Aktif' : 'Nonaktif' }} <i
                                            class="las la-redo-alt ms-1 fw-bold fs-2"></i>
                                    </button>
                                @else
                                    <span class="badge bg-{{ $row->email_verified_at_232187 ? 'lime' : 'red' }}">
                                        {{ $row->email_verified_at_232187 ? 'aktif' : 'nonaktif' }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="btn-list justify-content-end">
                                    <a class="btn btn-sm btn-primary" href="{{ route('user.edit', $row->id_232187) }}" title="Edit Pengguna">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-edit" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>
                                        Edit
                                    </a>
                                    
                                    <button 
                                        type="button"
                                        wire:click="delete({{ $row->id_232187 }})" 
                                        wire:confirm="Apakah Anda yakin ingin menghapus pengguna '{{ $row->username_232187 }}'? Data yang dihapus tidak dapat dikembalikan!"
                                        class="btn btn-sm btn-danger"
                                        title="Hapus Pengguna"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-datatable.empty colspan="10" />
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $this->rows->links() }}
    </div>
</div>
