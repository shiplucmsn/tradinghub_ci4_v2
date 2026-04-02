<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'fbusers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['oauth_provider', 'oauth_uid', 'firstname', 'lastname', 'email', 'gender', 'locale', 'picture', 'link', 'created', 'modified']; // Guessed based on common OAuth data
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function checkUser($data = [])
    {
        $builder = $this->db->table($this->table);
        $builder->select($this->primaryKey);
        $builder->where([
            'oauth_provider' => $data['oauth_provider'],
            'oauth_uid'      => $data['oauth_uid']
        ]);
        
        $prevQuery = $builder->get();
        $prevResult = $prevQuery->getRowArray();

        if ($prevResult) {
            $data['modified'] = date("Y-m-d H:i:s");
            $this->db->table($this->table)
                     ->where($this->primaryKey, $prevResult['id'])
                     ->update($data);
            $userID = $prevResult['id'];
        } else {
            $data['created'] = date("Y-m-d H:i:s");
            $data['modified'] = date("Y-m-d H:i:s");
            $this->db->table($this->table)->insert($data);
            $userID = $this->db->insertID();
        }

        return $userID ?: false;
    }
}
