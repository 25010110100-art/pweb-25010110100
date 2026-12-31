<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserModel extends CI_Model
{
    private $table = 'users';

    public function get_by_email($email)
    {
        return $this->db
            ->where('user_email', $email)
            ->get($this->table)
            ->row();
    }
}