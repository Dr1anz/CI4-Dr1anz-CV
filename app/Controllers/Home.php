<?php namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\SkillModel; 
use App\Models\PortofolioModel; 

class Home extends BaseController
{
    public function index()
    {
        $biodataModel = new BiodataModel();
        $pendidikanModel = new PendidikanModel();
        $pengalamanModel = new PengalamanModel();
        $skillModel = new SkillModel();
        $portofolioModel = new PortofolioModel();

        $id_user = 1;

        $data = [
            'title'      => 'My CV', 
            
            'biodata'    => $biodataModel->find($id_user),
            
            // Diurutkan berdasarkan tahun selesai (DESC) - Sudah Benar
            'pendidikan' => $pendidikanModel->where('user_id', $id_user)->orderBy('tahun_selesai', 'DESC')->findAll(),
            
            // INI PERBAIKANNYA: Diurutkan berdasarkan tanggal MULAI (DESC)
            'pengalaman' => $pengalamanModel->where('user_id', $id_user)->orderBy('tanggal_mulai', 'DESC')->findAll(),
            
            'skill'      => $skillModel->where('user_id', $id_user)->findAll(),
            'portofolio' => $portofolioModel->where('user_id', $id_user)->findAll(),
        ];

        // Memanggil view KONTEN (pages/home)
        return view('pages/home', $data);
    }
}