<?php

namespace App\Http\Controllers;

use App\BebasLaboratorium;
use App\BebasLaboratoriumChecklist;
use App\Pelanggan;
use App\Laboratorium;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BebasLaboratoriumController extends Controller
{
    /**
     * Display view bebas laboratorium
     */
    public function index()
    {
        return view('bebas-lab.daftar');
    }

    public function laporan()
    {
        if (!auth()->user()->laboran && !auth()->user()->pelanggan && !auth()->user()->koordinator && !auth()->user()->kalab)
            return response()->view('errors.403');

        $pelanggans = Pelanggan::get();
        return view('bebas-lab.daftar', compact('pelanggans'));
    }


    public function getByPelanggan($kode_pelanggan)
    {
        $data = BebasLaboratorium::with([
            'pelanggan',
            'laboratorium',
            'laboran',
            'periode'
        ])
            ->where('kode_pelanggan', $kode_pelanggan)
            ->get();

        return response()->json([
            'data' => $data
        ]);

        // dd($data->toArray());
    }


    // /**
    //  * Get data bebas laboratorium untuk datatable
    //  */
    // public function getData(Request $request)
    // {
    //     $kodePelanggan = $request->input('pelanggan_id');

    //     if (!$kodePelanggan) {
    //         return response()->json(['data' => []]);
    //     }

    //     $bebasLaboratoriums = BebasLaboratorium::where('kode_pelanggan', $kodePelanggan)
    //         ->with(['laboratorium', 'checklists'])
    //         ->get();

    //     $data = $bebasLaboratoriums->map(function ($bebas) {
    //         return [
    //             'id' => $bebas->id,
    //             'laboratorium_id' => $bebas->laboratorium_id,
    //             'laboratorium_name' => $bebas->laboratorium->nama_laboratorium ?? '-',
    //             'form_url' => $bebas->form_url ?? '#',
    //             'laboran_complete' => $bebas->isLaboranChecklistComplete(),
    //             'kalab_complete' => $bebas->isKalabChecklistComplete(),
    //             'checklists' => $bebas->checklists->toArray(),
    //         ];
    //     });

    //     return response()->json(['data' => $data]);
    // }

    // /**
    //  * Get checklist items untuk preview/review
    //  */
    // public function getChecklists($bebasLaboratoriumId)
    // {
    //     $bebas = BebasLaboratorium::with('checklists')->findOrFail($bebasLaboratoriumId);

    //     return response()->json([
    //         'success' => true,
    //         'data' => $bebas->checklists,
    //     ]);
    // }

    // /**
    //  * Update checklist laboran
    //  */
    // public function updateLaboranChecklist(Request $request)
    // {
    //     $checklistId = $request->input('checklist_id');
    //     $isChecked = $request->input('is_checked', false);

    //     $checklist = BebasLaboratoriumChecklist::findOrFail($checklistId);
    //     $checklist->laboran_checked = $isChecked;
    //     $checklist->laboran_checked_at = $isChecked ? Carbon::now() : null;
    //     $checklist->save();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Checklist laboran berhasil diperbarui',
    //         'data' => $checklist,
    //     ]);
    // }

    // /**
    //  * Update checklist kalab
    //  */
    // public function updateKalabChecklist(Request $request)
    // {
    //     $checklistId = $request->input('checklist_id');
    //     $isChecked = $request->input('is_checked', false);

    //     $checklist = BebasLaboratoriumChecklist::findOrFail($checklistId);
    //     $checklist->kalab_checked = $isChecked;
    //     $checklist->kalab_checked_at = $isChecked ? Carbon::now() : null;
    //     $checklist->save();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Checklist kalab berhasil diperbarui',
    //         'data' => $checklist,
    //     ]);
    // }

    // /**
    //  * Get pelanggan untuk select dropdown
    //  */
    // public function getPelangganList()
    // {
    //     $pelanggans = Pelanggan::select('id', 'nama_pelanggan')->get();

    //     return response()->json(['data' => $pelanggans]);
    // }
}
