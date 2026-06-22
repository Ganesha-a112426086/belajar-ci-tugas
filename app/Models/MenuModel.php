<?php
namespace App\Models;
use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table      = 'menu';
    protected $primaryKey = 'id_menu';
    // Tambahkan 'foto' di bagian belakang
    protected $allowedFields = ['nama_menu', 'kategori', 'deskripsi', 'harga', 'foto'];
}