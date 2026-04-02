<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerLoginModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function postDataForTimeline($cus_idAndFriendId = [])
    {
        if (empty($cus_idAndFriendId)) {
            return [];
        }

        return $this->db->table('cld_businesses as t1')
                        ->select('t1.cmap, t1.cthumbnail, t1.cname, t1.clongdetails, t2.cus_image, t2.cus_post_content, t2.id, t2.cus_id, t2.shared_cumtomer_name')
                        ->join('customer_post as t2', 't1.id = t2.cus_id', 'LEFT')
                        ->whereIn('t1.id', $cus_idAndFriendId)
                        ->orderBy('t2.id', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function CustomerFriendId($customerID = null)
    {
        $row = $this->db->table('cld_businesses')
                        ->select('*')
                        ->where('id', $customerID)
                        ->get()
                        ->getRow();
        
        return (!empty($row->friend_requested)) ? json_decode($row->friend_requested) : '';
    }

    public function CustomerFriendRequestId($customerID = null, $ActiveCus_id = null)
    {
        return $this->db->table('cld_businesses')
                        ->select('friend_requested')
                        ->where('id', $ActiveCus_id)
                        ->get()
                        ->getRow();
    }

    public function friendRequest($ActiveCusId = null)
    {
        $row = $this->db->table('cld_businesses')
                        ->select('id, friend_requested')
                        ->where('id', $ActiveCusId)
                        ->get()
                        ->getRow();
        
        return (!empty($row->friend_requested)) ? $row->friend_requested : '';
    }

    public function CustomerFriendRequest($customerID, $save = [])
    {
        return $this->db->table('cld_businesses')
                        ->where('id', $customerID)
                        ->update($save);
    }

    public function CustomerFriendRequestUpdate($friend_requested = [], $ActiveCusId = null, $customerID = null)
    {
        $friend_requestedJson = json_encode(array_values($friend_requested));
        $this->db->table('cld_businesses')
                 ->where('id', $ActiveCusId)
                 ->update(['friend_requested' => $friend_requestedJson]);

        $row = $this->db->table('cld_businesses')
                        ->select('friend_id')
                        ->where('id', $ActiveCusId)
                        ->get()
                        ->getRowArray();

        if (empty($row['friend_id'])) {
            $existingFriend = [];
        } else {
            $existingFriend = json_decode($row['friend_id']);
        }

        array_push($existingFriend, $customerID);
        $friendListJson = json_encode($existingFriend);

        return $this->db->table('cld_businesses')
                        ->where('id', $ActiveCusId)
                        ->update(['friend_id' => $friendListJson]);
    }

    public function customerData($myFriendId = [])
    {
        $results = [];
        foreach ($myFriendId as $value) {
            $row = $this->db->table('cld_businesses as t1')
                            ->select('id, cname, cthumbnail')
                            ->where('t1.id', $value)
                            ->get()
                            ->getRow();
            if ($row) {
                $results[] = $row;
            }
        }
        return (!empty($results)) ? $results : '';
    }

    public function messageDataInsert($message = [])
    {
        return $this->db->table('customer_message')->insert($message);
    }

    public function customerInboxMessage($ActiveCus_id = null)
    {
        return $this->db->table('customer_message')
                        ->select('message, senderName')
                        ->where('receiver_cus_id', $ActiveCus_id)
                        ->get()
                        ->getResult();
    }

    public function CustomerShareId($postId = null)
    {
        $query = $this->db->table('customer_post')
                        ->select('*')
                        ->where('id', $postId)
                        ->get();

        foreach ($query->getResult() as $key) {
            $ActiveCus_id = session()->get('CustomerAccessId');
            $cus_id = $key->cus_id;
            $cus_image = $key->cus_image;
            $cus_post_content = $key->cus_post_content;

            $row = $this->db->table('cld_businesses')
                            ->select('cname')
                            ->where('id', $cus_id)
                            ->get()
                            ->getRow();

            $cname = $row ? $row->cname : '';

            $data = [
                'cus_id'               => $ActiveCus_id,
                'shared_cumtomer_name' => $cname,
                'cus_image'            => $cus_image,
                'cus_post_content'     => $cus_post_content,
            ];
            $this->db->table('customer_post')->insert($data);
        }
    }

    public function CustomerShareRequestId($postId = null, $save = null)
    {
        return $this->db->table('customer_post')
                        ->where('id', $postId)
                        ->update($save);
    }
}
