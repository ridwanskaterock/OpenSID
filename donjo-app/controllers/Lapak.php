<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Lapak extends Web_Controller {

    private $json_file;
    private $upload_path;
    private $desa_folder;

    public function __construct() {
        parent::__construct();

        // Determine desa folder
        if (is_dir(FCPATH . 'desa')) {
            $this->desa_folder = 'desa';
        } elseif (is_dir(FCPATH . 'desa-contoh')) {
            $this->desa_folder = 'desa-contoh';
        } else {
            // Fallback, should creation be needed
            $this->desa_folder = 'desa';
        }

        // Setup paths
        $this->json_file = FCPATH . $this->desa_folder . '/data/produk.json';
        $this->upload_path = FCPATH . $this->desa_folder . '/upload/lapak/';

        // Load models required for the theme layout
        $this->load->model('header_model');
        $this->load->model('config_model');
        $this->load->model('first_menu_m');
        $this->load->model('first_artikel_m');
        $this->load->model('web_widget_model');
        $this->load->model('track_model');
    }

    private function _check_admin() {
        // Simple admin check based on OpenSID standard session
        if (!isset($_SESSION['siteman']) || $_SESSION['siteman'] != 1) {
            $this->session->set_flashdata('flash_message', 'Anda harus login sebagai admin untuk mengakses halaman ini.');
            redirect('siteman');
        }
    }

    private function _get_produk() {
        if (!file_exists($this->json_file)) {
            return [];
        }
        $json = file_get_contents($this->json_file);
        return json_decode($json, true) ?: [];
    }

    private function _save_produk($data) {
        // Ensure directory exists
        $dir = dirname($this->json_file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Use flock for simple race condition handling
        $fp = fopen($this->json_file, 'c+');
        if (flock($fp, LOCK_EX)) {
            ftruncate($fp, 0);
            fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
            fflush($fp);
            flock($fp, LOCK_UN);
        }
        fclose($fp);
    }

    private function _get_common_data(&$data) {
        $data['desa'] = $this->config_model->get_data();
        $data['menu_atas'] = $this->first_menu_m->list_menu_atas();
        $data['menu_kiri'] = $this->first_menu_m->list_menu_kiri();
        $data['teks_berjalan'] = $this->first_artikel_m->get_teks_berjalan();
        $data['slide_artikel'] = $this->first_artikel_m->slide_show();
        $data['slider_gambar'] = $this->first_artikel_m->slider_gambar();
        $data['w_cos']  = $this->web_widget_model->get_widget_aktif();
        $this->web_widget_model->get_widget_data($data);
        $data['data_config'] = $this->config_model->get_data();

        // Ensure xss cleaning for widget output
        $list_kolom = array('w_cos');
        foreach ($list_kolom as $kolom) {
            if (isset($data[$kolom])) {
                $data[$kolom] = $this->security->xss_clean($data[$kolom]);
            }
        }

        // Pass desa folder to view if needed
        $data['desa_folder'] = $this->desa_folder;
    }

    public function index() {
        $data = $this->includes;
        $data['produk'] = $this->_get_produk();
        $data['main_content'] = 'lapak/index';
        $data['heading'] = 'Pasar Desa';

        $this->_get_common_data($data);
        $this->set_template('layouts/lapak.tpl.php');
        $this->load->view($this->template, $data);
    }

    public function detail($id) {
        $products = $this->_get_produk();
        $product = null;
        foreach ($products as $p) {
            if ($p['id'] == $id) {
                $product = $p;
                break;
            }
        }

        if (!$product) {
            redirect('lapak');
        }

        $data = $this->includes;
        $data['p'] = $product;
        $data['main_content'] = 'lapak/detail';
        $data['heading'] = $product['nama'];

        $this->_get_common_data($data);
        $this->set_template('layouts/lapak.tpl.php');
        $this->load->view($this->template, $data);
    }

    public function admin() {
        $this->_check_admin();

        $data = $this->includes;
        $data['produk'] = $this->_get_produk();
        $data['main_content'] = 'lapak/admin';
        $data['heading'] = 'Admin Lapak';

        $this->_get_common_data($data);
        $this->set_template('layouts/lapak.tpl.php');
        $this->load->view($this->template, $data);
    }

    public function tambah() {
        $this->_check_admin();

        $data = $this->includes;
        $data['main_content'] = 'lapak/form';
        $data['heading'] = 'Tambah Produk';

        $this->_get_common_data($data);
        $this->set_template('layouts/lapak.tpl.php');
        $this->load->view($this->template, $data);
    }

    public function simpan() {
        $this->_check_admin();

        $produk = $this->_get_produk();

        // Ensure upload directory exists
        if (!is_dir($this->upload_path)) {
            mkdir($this->upload_path, 0755, true);
        }

        $gambar = 'default.jpg';
        if (!empty($_FILES['gambar']['name'])) {
            $config['upload_path'] = $this->upload_path;
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $gambar = $upload_data['file_name'];
            }
        }

        $new_product = [
            'id' => uniqid(),
            'nama' => $this->input->post('nama', TRUE),
            'harga' => $this->input->post('harga', TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE),
            'penjual' => $this->input->post('penjual', TRUE),
            'telepon' => $this->input->post('telepon', TRUE),
            'gambar' => $gambar
        ];

        $produk[] = $new_product;
        $this->_save_produk($produk);
        redirect('lapak/admin');
    }

    public function hapus($id) {
        $this->_check_admin();

        $produk = $this->_get_produk();
        $new_produk = [];
        foreach ($produk as $p) {
            if ($p['id'] != $id) {
                $new_produk[] = $p;
            } else {
                if ($p['gambar'] && $p['gambar'] != 'default.jpg') {
                    @unlink($this->upload_path . $p['gambar']);
                }
            }
        }
        $this->_save_produk($new_produk);
        redirect('lapak/admin');
    }
}
