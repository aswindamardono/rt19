<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengunjung_model extends CI_Model {

    private static $table_checked = false;

    public function __construct() {
        parent::__construct();
        $this->ensure_table();
    }

    /**
     * Pastikan tabel tb_pengunjung tersedia di database
     */
    private function ensure_table() {
        if (self::$table_checked) {
            return;
        }
        self::$table_checked = true;

        if (!$this->db->table_exists('tb_pengunjung')) {
            $sql = "CREATE TABLE IF NOT EXISTS `tb_pengunjung` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `tipe` enum('guest','login') NOT NULL DEFAULT 'guest',
                `user_id` int(11) DEFAULT NULL,
                `ip_address` varchar(45) DEFAULT NULL,
                `user_agent` varchar(255) DEFAULT NULL,
                `halaman` varchar(255) DEFAULT NULL,
                `tanggal` date NOT NULL,
                `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_tipe_tanggal` (`tipe`, `tanggal`),
                KEY `idx_user_id` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($sql);
        }
    }

    /**
     * Catat kunjungan user sebelum login (halaman awal / landing page)
     * Dicatat sekali per sesi per hari agar tidak membengkak saat refresh / pindah menu
     */
    public function record_guest($halaman = '') {
        if ($this->session->userdata('logged_in')) {
            return false;
        }

        $today = date('Y-m-d');
        if ($this->session->userdata('visited_guest_date') === $today) {
            return false;
        }

        $inserted = $this->_insert_visit('guest', null, $halaman);
        if ($inserted) {
            $this->session->set_userdata('visited_guest_date', $today);
        }
        return $inserted;
    }

    /**
     * Catat kunjungan user yang sudah login
     * Dipanggil saat login berhasil (force = true) atau saat sesi aktif di hari baru
     */
    public function record_login($user_id, $halaman = '', $force = false) {
        if (empty($user_id)) {
            return false;
        }

        $today = date('Y-m-d');
        if (!$force && $this->session->userdata('visited_login_date') === $today) {
            return false;
        }

        $inserted = $this->_insert_visit('login', (int) $user_id, $halaman);
        if ($inserted) {
            $this->session->set_userdata('visited_login_date', $today);
        }
        return $inserted;
    }

    private function _insert_visit($tipe, $user_id = null, $halaman = '') {
        $uri = $halaman !== '' ? $halaman : $this->uri->uri_string();
        if ($uri === '') {
            $uri = 'home';
        }

        $user_agent = $this->input->user_agent();
        if (is_string($user_agent) && strlen($user_agent) > 255) {
            $user_agent = substr($user_agent, 0, 255);
        }

        $data = [
            'tipe'       => $tipe,
            'user_id'    => $user_id,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $user_agent ?: null,
            'halaman'    => substr($uri, 0, 255),
            'tanggal'    => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        return $this->db->insert('tb_pengunjung', $data);
    }

    /**
     * Total kunjungan berdasarkan tipe ('guest' atau 'login')
     */
    public function get_total($tipe) {
        $this->db->where('tipe', $tipe);
        return (int) $this->db->count_all_results('tb_pengunjung');
    }

    /**
     * Kunjungan hari ini berdasarkan tipe ('guest' atau 'login')
     */
    public function get_today($tipe) {
        $this->db->where('tipe', $tipe);
        $this->db->where('tanggal', date('Y-m-d'));
        return (int) $this->db->count_all_results('tb_pengunjung');
    }

    /**
     * Kunjungan bulan ini berdasarkan tipe ('guest' atau 'login')
     */
    public function get_this_month($tipe) {
        $this->db->where('tipe', $tipe);
        $this->db->where('MONTH(tanggal)', date('m'));
        $this->db->where('YEAR(tanggal)', date('Y'));
        return (int) $this->db->count_all_results('tb_pengunjung');
    }

    /**
     * Ambil ringkasan statistik untuk kedua tipe pengunjung
     */
    public function get_summary() {
        return [
            'guest_total' => $this->get_total('guest'),
            'guest_today' => $this->get_today('guest'),
            'guest_month' => $this->get_this_month('guest'),
            'login_total' => $this->get_total('login'),
            'login_today' => $this->get_today('login'),
            'login_month' => $this->get_this_month('login'),
        ];
    }
}
