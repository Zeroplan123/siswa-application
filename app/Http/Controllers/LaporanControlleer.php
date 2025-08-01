<?php

namespace App\Http\Controllers;

use App\Models\student;
use Illuminate\Http\Request;

class LaporanControlleer extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $siswaAktif = student::where('status', 'aktif')->count(); 
        $siswaNonAktif = student::where('status', 'tidak aktif')->count(); 
        $totalKelas = Student::select('kelas')->count(); 
        $student = student::count();
        $students = student::all();
        $siswalaki = student::where('jenis_kelamin', 'Laki-laki')->count();
        $siswaPerempuan = student::where('jenis_kelamin', 'Perempuan')->count();
        return view('laporan', ['title' => 'Laporan','totalSiswa' => $student,'siswaAktif' => $siswaAktif,'siswaNonAktif' => $siswaNonAktif,'totalKelas' => $totalKelas, 'students' => $students, 'SiswaLaki' => $siswalaki,'SiswaPerempuan' => $siswaPerempuan]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
