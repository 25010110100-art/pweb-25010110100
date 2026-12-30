<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('val_message_id')) {
    /**
     * Mengatur pesan error form_validation ke Bahasa Indonesia.
     */
    function val_message_id()
    {
        $CI =& get_instance();
        $CI->form_validation->set_message('required', '{field} wajib diisi.');
        $CI->form_validation->set_message('min_length', '{field} minimal {param} karakter.');
        $CI->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
        $CI->form_validation->set_message('is_unique', '{field} sudah digunakan.');
        $CI->form_validation->set_message('alpha_numeric', '{field} hanya boleh berisi huruf dan angka.');
        $CI->form_validation->set_message('integer', '{field} harus berupa bilangan bulat.');
        $CI->form_validation->set_message('greater_than', '{field} harus lebih besar dari {param}.');
        $CI->form_validation->set_message('greater_than_equal_to', '{field} tidak boleh kurang dari {param}.');
        $CI->form_validation->set_message('in_list', '{field} harus dipilih dari pilihan yang tersedia.');
        $CI->form_validation->set_message('valid_email', '{field} harus berupa alamat email yang valid.');
    }
}

if ( ! function_exists('rupiah')) {
    /**
     * Memformat angka menjadi format Rupiah, contoh: Rp 1.250.000
     */
    function rupiah($angka)
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if ( ! function_exists('gambar_url')) {
    /**
     * Mengembalikan URL gambar produk, atau gambar default jika kosong/tidak ada.
     */
    function gambar_url($nama_file = NULL)
    {
        if ( ! empty($nama_file) && file_exists(FCPATH . 'assets/img/produk/' . $nama_file)) {
            return base_url('assets/img/produk/' . $nama_file);
        }
        return base_url('assets/img/default.jpeg');
    }
}