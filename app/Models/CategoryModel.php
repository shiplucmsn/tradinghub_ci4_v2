<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'gallery';
    protected $allowedFields = ['title', 'file_name'];

    public function save_upload($title, $image)
    {
        $data = [
            'title'     => $title,
            'file_name' => $image,
        ];
        return $this->db->table($this->table)->insert($data);
    }
}
