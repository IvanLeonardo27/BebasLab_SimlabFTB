@extends('layouts.app')

@section('title', 'Daftar Bebas Lab')

@section("content")

    <div class="row">
        <div class="col-sm-6">
            <h2>Bebas Laboratorium</h2>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <label for="pelanggan">Pelanggan:</label>
            <select id="pelanggan" class="select2">
                <option selected disabled hidden>-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $pelanggan)
                    @if(auth()->user()->laboran || auth()->user()->koordinator || auth()->user()->kalab)
                        <option value="{{ $pelanggan->kode_pelanggan }}">{{ $pelanggan->nama_pelanggan }}</option>
                    @elseif(auth()->user()->pelanggan)
                        @if(auth()->user()->pelanggan->kode_pelanggan == $pelanggan->kode_pelanggan)
                            <option value="{{ $pelanggan->kode_pelanggan }}">{{ $pelanggan->nama_pelanggan }}</option>
                        @endif
                    @endif
                @endforeach
            </select>

        </div>
    </div><br>

    <div class="row" style="margin-top: 20px;">
        <div class="col-sm-12">
            <table id="tabel-pemakaian" class="datatable stripe hover row-border order-column cell-border"
                style="width:100%">
                <thead>
                    <tr>
                        <th>Laboratorium</th>
                        <th>Preview</th>
                        <th>Acc Laboran</th>
                        <th>Acc Kalab</th>
                        <th>Form Bebas Lab</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>



@endsection

@section('scripts')
    <script type="text/javascript" src="{{ URL::asset('js/custom-data-table.js') }}"></script>
    <script type="text/javascript">
        var kode_pelanggan;
        var currentBebasLabId;

        $(document).ready(function () {
            var dt = $('#tabel-pemakaian').DataTable(tableOptions);
            $('.select2').select2();

            // Saat pelanggan dipilih
            $('#pelanggan').on('change', function () {
                console.log('change jalan');
                kode_pelanggan = this.value;

                $.ajax({
                    type: 'GET',
                    url: '/bebas-lab/' + kode_pelanggan,
                    success: function (data) {
                        dt.clear().draw();
                        var rows = data.data;
                        if (rows && rows.length > 0) {
                            for (var i = 0; i < rows.length; i++) {
                                var row = rows[i];

                                var btnPreview = "<button class='btn btn-info btn-sm' onclick='openPreview(" + row.id + ")'>"
                                    + "<i class='fas fa-eye'></i> Preview</button>";

                                var btnAccLaboran = "<button class='btn btn-warning btn-sm' onclick='openAccLaboran(" + row.id + ")'>"
                                    + "<i class='fas fa-check'></i> Acc Laboran</button>";

                                var btnAccKalab = "<button class='btn btn-success btn-sm' onclick='openAccKalab(" + row.id + ")'>"
                                    + "<i class='fas fa-check-double'></i> Acc Kalab</button>";

                                var btnForm = "<button class='btn btn-primary btn-sm' onclick='openFormBebasLab(" + row.id + ")'>"
                                    + "<i class='fas fa-file-alt'></i> Form</button>";

                                var d =
                                    "<tr>"
                                    + "<td>" + row.laboratorium.nama_laboratorium + "</td>"
                                    + "<td>" + btnPreview + "</td>"
                                    + "<td>" + btnAccLaboran + "</td>"
                                    + "<td>" + btnAccKalab + "</td>"
                                    + "<td>" + btnForm + "</td>"
                                    + "</tr>";

                                dt.row.add($(d).get(0));
                            }
                            dt.draw();
                        }
                    },
                    error: function () {
                        alert('Gagal mengambil data bebas lab.');
                    }
                });
            });
        });

        // ── PREVIEW CHECKLIST ──────────────────────────────────────
        function openPreview(id) {
            currentBebasLabId = id;
            $.ajax({
                type: 'GET',
                url: '/bebas-lab/detail/' + id,
                success: function (data) {
                    var html = "<table class='table table-bordered'>"
                        + "<tr><td>Bebas pinjaman peralatan dan kunci loker</td>"
                        + "<td>" + (data.ck_bebas_pinjaman ? '✅' : '❌') + "</td></tr>"
                        + "<tr><td>Sudah membersihkan biakan bakteri (coldroom, CTR)</td>"
                        + "<td>" + (data.ck_buka_bakteri ? '✅' : '❌') + "</td></tr>"
                        + "<tr><td>Sudah membayar bahan kimia dan media yang digunakan</td>"
                        + "<td>" + (data.ck_bayar_bahan ? '✅' : '❌') + "</td></tr>"
                        + "<tr><td>Alat gelas bersih dari label atau coret-coretan</td>"
                        + "<td>" + (data.ck_alat_bersih ? '✅' : '❌') + "</td></tr>"
                        + "<tr><td>Alat yang pecah atau rusak telah diganti</td>"
                        + "<td>" + (data.ck_alat_ganti ? '✅' : '❌') + "</td></tr>"
                        + "</table>";

                    $('#preview-content').html(html);
                    $('#modalPreview').modal('show');
                }
            });
        }

        // ── ACC LABORAN ────────────────────────────────────────────
        function openAccLaboran(id) {
            currentBebasLabId = id;
            $.ajax({
                type: 'GET',
                url: '/bebas-lab/detail/' + id,
                success: function (data) {
                    var html = "<table class='table table-bordered'>"
                        + "<tr><td>Bebas pinjaman peralatan dan kunci loker</td>"
                        + "<td><input type='checkbox' name='ck_bebas_pinjaman' " + (data.ck_bebas_pinjaman ? 'checked' : '') + "></td></tr>"
                        + "<tr><td>Sudah membersihkan biakan bakteri (coldroom, CTR)</td>"
                        + "<td><input type='checkbox' name='ck_buka_bakteri' " + (data.ck_buka_bakteri ? 'checked' : '') + "></td></tr>"
                        + "<tr><td>Sudah membayar bahan kimia dan media yang digunakan</td>"
                        + "<td><input type='checkbox' name='ck_bayar_bahan' " + (data.ck_bayar_bahan ? 'checked' : '') + "></td></tr>"
                        + "<tr><td>Alat gelas bersih dari label atau coret-coretan</td>"
                        + "<td><input type='checkbox' name='ck_alat_bersih' " + (data.ck_alat_bersih ? 'checked' : '') + "></td></tr>"
                        + "<tr><td>Alat yang pecah atau rusak telah diganti</td>"
                        + "<td><input type='checkbox' name='ck_alat_ganti' " + (data.ck_alat_ganti ? 'checked' : '') + "></td></tr>"
                        + "</table>";

                    $('#acc-laboran-content').html(html);
                    $('#modalAccLaboran').modal('show');
                }
            });
        }

        function saveLaboranChecklist() {
            var payload = {
                id: currentBebasLabId,
                ck_bebas_pinjaman: $('input[name=ck_bebas_pinjaman]').is(':checked') ? 1 : 0,
                ck_buka_bakteri: $('input[name=ck_buka_bakteri]').is(':checked') ? 1 : 0,
                ck_bayar_bahan: $('input[name=ck_bayar_bahan]').is(':checked') ? 1 : 0,
                ck_alat_bersih: $('input[name=ck_alat_bersih]').is(':checked') ? 1 : 0,
                ck_alat_ganti: $('input[name=ck_alat_ganti]').is(':checked') ? 1 : 0,
                _token: '{{ csrf_token() }}'
            };

            $.ajax({
                type: 'POST',
                url: '/bebas-lab/acc-laboran',
                data: payload,
                success: function (res) {
                    $('#modalAccLaboran').modal('hide');
                    alert('Checklist laboran berhasil disimpan.');
                    $('#pelanggan').trigger('change'); // refresh tabel
                },
                error: function () {
                    alert('Gagal menyimpan checklist laboran.');
                }
            });
        }

        // ── ACC KALAB ──────────────────────────────────────────────
        function openAccKalab(id) {
            currentBebasLabId = id;
            $.ajax({
                type: 'GET',
                url: '/bebas-lab/detail/' + id,
                success: function (data) {
                    var statusOptions =
                        "<option value='1' " + (data.status_bebas == 1 ? 'selected' : '') + ">Bebas</option>"
                        + "<option value='0' " + (data.status_bebas == 0 ? 'selected' : '') + ">Ditolak</option>";

                    var html = "<div class='form-group'>"
                        + "<label>Status Bebas Lab</label>"
                        + "<select id='kalab-status' class='form-control'>" + statusOptions + "</select>"
                        + "</div>"
                        + "<div class='form-group'>"
                        + "<label>Catatan</label>"
                        + "<textarea id='kalab-catatan' class='form-control' rows='3'>" + (data.catatan || '') + "</textarea>"
                        + "</div>";

                    $('#acc-kalab-content').html(html);
                    $('#modalAccKalab').modal('show');
                }
            });
        }

        function saveKalabChecklist() {
            $.ajax({
                type: 'POST',
                url: '/bebas-lab/acc-kalab',
                data: {
                    id: currentBebasLabId,
                    status_bebas: $('#kalab-status').val(),
                    catatan: $('#kalab-catatan').val(),
                    _token: '{{ csrf_token() }}'
                },
                success: function (res) {
                    $('#modalAccKalab').modal('hide');
                    alert('Acc kalab berhasil disimpan.');
                    $('#pelanggan').trigger('change');
                },
                error: function () {
                    alert('Gagal menyimpan acc kalab.');
                }
            });
        }

        // ── FORM BEBAS LAB ─────────────────────────────────────────
        function openFormBebasLab(id) {
            currentBebasLabId = id;
            $.ajax({
                type: 'GET',
                url: '/bebas-lab/detail/' + id,
                success: function (data) {
                    var html = "<table class='table table-bordered'>"
                        + "<tr><th>No. Surat</th><td>" + (data.no_surat || '-') + "</td></tr>"
                        + "<tr><th>Laboratorium</th><td>" + data.nama_laboratorium + "</td></tr>"
                        + "<tr><th>Periode</th><td>" + data.nama_periode + "</td></tr>"
                        + "<tr><th>Tanggal Pengajuan</th><td>" + data.tanggal_pengajuan + "</td></tr>"
                        + "<tr><th>Laboran</th><td>" + (data.nama_laboran || '-') + "</td></tr>"
                        + "<tr><th>Status</th><td>" + (data.status_bebas == 1 ? 'Bebas' : data.status_bebas == 0 ? 'Ditolak' : 'Proses') + "</td></tr>"
                        + "<tr><th>Catatan</th><td>" + (data.catatan || '-') + "</td></tr>"
                        + "</table>";

                    $('#form-bebas-lab-content').html(html);
                    $('#modalFormBebasLab').modal('show');
                }
            });
        }
    </script>
    <!-- <script>
                                                                            let currentBebasLabId = null;
                                                                            let checklistData = [];

                                                                            $(document).ready(function () {
                                                                                // Load pelanggan list
                                                                                loadPelangganList();

                                                                                // Datatable initialization
                                                                                $('#tabel-pemakaian').DataTable({
                                                                                    "autoWidth": false,
                                                                                    "ordering": true,
                                                                                    "columnDefs": [
                                                                                        {
                                                                                            "render": function (data, type, row) {
                                                                                                if (type === 'display') {
                                                                                                    return `<button class="btn btn-sm btn-info" onclick="showPreview(${row.id})">
                                                                                                                            <i class="fas fa-eye"></i> Preview
                                                                                                                        </button>`;
                                                                                                }
                                                                                                return data;
                                                                                            },
                                                                                            "targets": 1
                                                                                        },
                                                                                        {
                                                                                            "render": function (data, type, row) {
                                                                                                if (type === 'display') {
                                                                                                    return `<button class="btn btn-sm btn-warning" onclick="showAccLaboran(${row.id})">
                                                                                                                            <i class="fas fa-check-circle"></i> Acc
                                                                                                                        </button>`;
                                                                                                }
                                                                                                return data;
                                                                                            },
                                                                                            "targets": 2
                                                                                        },
                                                                                        {
                                                                                            "render": function (data, type, row) {
                                                                                                if (type === 'display') {
                                                                                                    return `<button class="btn btn-sm btn-warning" onclick="showAccKalab(${row.id})">
                                                                                                                            <i class="fas fa-check-circle"></i> Acc
                                                                                                                        </button>`;
                                                                                                }
                                                                                                return data;
                                                                                            },
                                                                                            "targets": 3
                                                                                        },
                                                                                        {
                                                                                            "render": function (data, type, row) {
                                                                                                if (type === 'display') {
                                                                                                    let url = row.form_url ? row.form_url : '#';
                                                                                                    let target = row.form_url ? '_blank' : 'javascript:void(0)';
                                                                                                    return `<a href="${url}" target="${target}" class="btn btn-sm btn-success" 
                                                                                                                            onclick="${!row.form_url ? 'showFormBebasLab(event)' : ''}">
                                                                                                                            <i class="fas fa-link"></i> Form
                                                                                                                        </a>`;
                                                                                                }
                                                                                                return data;
                                                                                            },
                                                                                            "targets": 4
                                                                                        }
                                                                                    ]
                                                                                });

                                                                                // Load data when pelanggan selected
                                                                                $('#pelanggan').on('change', function () {
                                                                                    let pelangganId = $(this).val();
                                                                                    loadData(pelangganId);
                                                                                });
                                                                            });

                                                                            function loadPelangganList() {
                                                                                $.ajax({
                                                                                    url: '/bebas-lab/pelanggan-list',
                                                                                    type: 'GET',
                                                                                    success: function (response) {
                                                                                        let html = '<option selected disabled hidden>-- Pilih Pelanggan --</option>';
                                                                                        response.data.forEach(function (pelanggan) {
                                                                                            html += `<option value="${pelanggan.id}">${pelanggan.nama_pelanggan}</option>`;
                                                                                        });
                                                                                        $('#pelanggan').html(html);
                                                                                        $('#pelanggan').select2({
                                                                                            placeholder: 'Pilih Pelanggan',
                                                                                            allowClear: true
                                                                                        });
                                                                                    }
                                                                                });
                                                                            }

                                                                            function loadData(pelangganId) {
                                                                                $.ajax({
                                                                                    url: '/bebas-lab/data',
                                                                                    type: 'GET',
                                                                                    data: { pelanggan_id: pelangganId },
                                                                                    success: function (response) {
                                                                                        let table = $('#tabel-pemakaian').DataTable();
                                                                                        table.clear().draw();

                                                                                        if (response.data.length > 0) {
                                                                                            response.data.forEach(function (item) {
                                                                                                table.row.add([
                                                                                                    item.laboratorium_name,
                                                                                                    '',  // Preview button
                                                                                                    '',  // Acc Laboran button
                                                                                                    '',  // Acc Kalab button
                                                                                                    ''   // Form Bebas Lab button
                                                                                                ]).draw(false);
                                                                                            });

                                                                                            // Draw ulang untuk render buttons
                                                                                            table.draw();
                                                                                        }
                                                                                    }
                                                                                });
                                                                            }

                                                                            function loadChecklists(bebasLabId) {
                                                                                $.ajax({
                                                                                    url: `/bebas-lab/checklists/${bebasLabId}`,
                                                                                    type: 'GET',
                                                                                    success: function (response) {
                                                                                        if (response.success) {
                                                                                            checklistData = response.data;
                                                                                        }
                                                                                    }
                                                                                });
                                                                            }

                                                                            function showPreview(bebasLabId) {
                                                                                currentBebasLabId = bebasLabId;
                                                                                loadChecklists(bebasLabId);

                                                                                let html = '<div class="list-group">';
                                                                                checklistData.forEach(function (item, index) {
                                                                                    html += `
                                                                                                    <div class="list-group-item">
                                                                                                        <div class="custom-control custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input" id="preview${item.id}" 
                                                                                                                   ${item.laboran_checked ? 'checked' : ''} disabled>
                                                                                                            <label class="custom-control-label" for="preview${item.id}">
                                                                                                                ${index + 1}. ${item.checklist_text}
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                `;
                                                                                });
                                                                                html += '</div>';

                                                                                $('#preview-content').html(html);
                                                                                $('#modalPreview').modal('show');
                                                                            }

                                                                            function showAccLaboran(bebasLabId) {
                                                                                currentBebasLabId = bebasLabId;
                                                                                loadChecklists(bebasLabId);

                                                                                let html = '<div class="list-group">';
                                                                                checklistData.forEach(function (item, index) {
                                                                                    html += `
                                                                                                    <div class="list-group-item">
                                                                                                        <div class="custom-control custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input laboran-check" id="laboran${item.id}" 
                                                                                                                   data-id="${item.id}" ${item.laboran_checked ? 'checked' : ''}>
                                                                                                            <label class="custom-control-label" for="laboran${item.id}">
                                                                                                                ${index + 1}. ${item.checklist_text}
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                `;
                                                                                });
                                                                                html += '</div>';

                                                                                $('#acc-laboran-content').html(html);
                                                                                $('#modalAccLaboran').modal('show');
                                                                            }

                                                                            function showAccKalab(bebasLabId) {
                                                                                currentBebasLabId = bebasLabId;
                                                                                loadChecklists(bebasLabId);

                                                                                let html = '<div class="list-group">';
                                                                                checklistData.forEach(function (item, index) {
                                                                                    html += `
                                                                                                    <div class="list-group-item">
                                                                                                        <div class="custom-control custom-checkbox">
                                                                                                            <input type="checkbox" class="custom-control-input kalab-check" id="kalab${item.id}" 
                                                                                                                   data-id="${item.id}" ${item.kalab_checked ? 'checked' : ''}>
                                                                                                            <label class="custom-control-label" for="kalab${item.id}">
                                                                                                                ${index + 1}. ${item.checklist_text}
                                                                                                            </label>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                `;
                                                                                });
                                                                                html += '</div>';

                                                                                $('#acc-kalab-content').html(html);
                                                                                $('#modalAccKalab').modal('show');
                                                                            }

                                                                            function showFormBebasLab(event) {
                                                                                event.preventDefault();
                                                                                let html = '<div class="alert alert-info">';
                                                                                html += '<p><strong>Form Bebas Lab belum tersedia.</strong></p>';
                                                                                html += '<p>Silakan hubungi administrator untuk mendapatkan link form.</p>';
                                                                                html += '</div>';

                                                                                $('#form-bebas-lab-content').html(html);
                                                                                $('#modalFormBebasLab').modal('show');
                                                                            }

                                                                            function saveLaboranChecklist() {
                                                                                let checkedItems = [];
                                                                                $('.laboran-check:checked').each(function () {
                                                                                    checkedItems.push($(this).data('id'));
                                                                                });

                                                                                // Save each checked item
                                                                                checkedItems.forEach(function (checklistId) {
                                                                                    $.ajax({
                                                                                        url: '/bebas-lab/laboran-checklist/update',
                                                                                        type: 'POST',
                                                                                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                                                                        data: {
                                                                                            checklist_id: checklistId,
                                                                                            is_checked: true
                                                                                        },
                                                                                        success: function (response) {
                                                                                            console.log('Checklist laboran diperbarui');
                                                                                        }
                                                                                    });
                                                                                });

                                                                                // Save unchecked items
                                                                                $('.laboran-check:not(:checked)').each(function () {
                                                                                    $.ajax({
                                                                                        url: '/bebas-lab/laboran-checklist/update',
                                                                                        type: 'POST',
                                                                                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                                                                        data: {
                                                                                            checklist_id: $(this).data('id'),
                                                                                            is_checked: false
                                                                                        }
                                                                                    });
                                                                                });

                                                                                $('#modalAccLaboran').modal('hide');
                                                                                alert('Checklist laboran berhasil disimpan');
                                                                            }

                                                                            function saveKalabChecklist() {
                                                                                let checkedItems = [];
                                                                                $('.kalab-check:checked').each(function () {
                                                                                    checkedItems.push($(this).data('id'));
                                                                                });

                                                                                // Save each checked item
                                                                                checkedItems.forEach(function (checklistId) {
                                                                                    $.ajax({
                                                                                        url: '/bebas-lab/kalab-checklist/update',
                                                                                        type: 'POST',
                                                                                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                                                                        data: {
                                                                                            checklist_id: checklistId,
                                                                                            is_checked: true
                                                                                        },
                                                                                        success: function (response) {
                                                                                            console.log('Checklist kalab diperbarui');
                                                                                        }
                                                                                    });
                                                                                });

                                                                                // Save unchecked items
                                                                                $('.kalab-check:not(:checked)').each(function () {
                                                                                    $.ajax({
                                                                                        url: '/bebas-lab/kalab-checklist/update',
                                                                                        type: 'POST',
                                                                                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                                                                                        data: {
                                                                                            checklist_id: $(this).data('id'),
                                                                                            is_checked: false
                                                                                        }
                                                                                    });
                                                                                });

                                                                                $('#modalAccKalab').modal('hide');
                                                                                alert('Checklist kalab berhasil disimpan');
                                                                            }
                                                                        </script> -->
@endsection