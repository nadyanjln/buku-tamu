<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mtamu extends CI_Model {

  public function view(){
    return $this->db->order_by('id_tamu', 'DESC')->get('tb_tamu')->result();
  }

  public function jml_tamu(){
    return $this->db->query('SELECT date(waktu) AS wkt,
     COUNT(waktu) AS jumlah FROM `tb_tamu` GROUP BY date(waktu)')->result();
  }

  public function validation($mode){
    $this->load->library('form_validation');
    if($mode == "save"){
      $this->form_validation->set_rules('input_nama', 'Nama', 'required|max_length[100]');
      $this->form_validation->set_rules('input_jeniskelamin', 'Jenis Kelamin', 'required');
      $this->form_validation->set_rules('input_alamat', 'Alamat', 'required');
    }else if($mode == "update"){
      $this->form_validation->set_rules('edit_nama', 'Nama', 'required|max_length[100]');
      $this->form_validation->set_rules('edit_jeniskelamin', 'Jenis Kelamin', 'required');
      $this->form_validation->set_rules('edit_alamat', 'Alamat', 'required');
    }
    return $this->form_validation->run();
  }

  private function upload_foto($field){
    if(!isset($_FILES[$field]) || !isset($_FILES[$field]['error']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE){
      return array('skipped' => true);
    }
    if($_FILES[$field]['error'] !== UPLOAD_ERR_OK){
      return array('skipped' => false, 'success' => false, 'error' => 'Upload error code: ' . $_FILES[$field]['error']);
    }
    $upload_path = FCPATH . 'uploads/foto_tamu/';
    if(!is_dir($upload_path)){
      @mkdir($upload_path, 0777, true);
    }
    if(!is_writable($upload_path)){
      return array('skipped' => false, 'success' => false, 'error' => 'Folder uploads/foto_tamu/ tidak bisa ditulis. Periksa permission.');
    }
    $config = array(
      'upload_path'   => $upload_path,
      'allowed_types' => 'jpg|jpeg|png|gif',
      'max_size'      => 2048,
      'encrypt_name'  => TRUE
    );
    $this->load->library('upload', $config);
    $this->upload->initialize($config);
    if($this->upload->do_upload($field)){
      $data = $this->upload->data();
      return array('skipped' => false, 'success' => true, 'path' => 'uploads/foto_tamu/' . $data['file_name']);
    }
    return array('skipped' => false, 'success' => false, 'error' => strip_tags($this->upload->display_errors('', ' ')));
  }

  public function save(){
    $upload = $this->upload_foto('input_foto');
    if(empty($upload['skipped']) && empty($upload['success'])){
      return array('success' => false, 'error' => $upload['error']);
    }

    $username = trim((string)$this->input->post('input_username'));
    $password = (string)$this->input->post('input_password');

    if($username !== '' && $this->username_exists($username)){
      return array('success' => false, 'error' => 'Username sudah dipakai tamu lain.');
    }

    $data = array(
      "nama"           => $this->input->post('input_nama'),
      "jenis_kelamin"  => $this->input->post('input_jeniskelamin'),
      "alamat"         => $this->input->post('input_alamat'),
      "username"       => $username !== '' ? $username : null,
      "password"       => $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null,
      "waktu"          => $this->input->post('input_waktu')
    );
    if(!empty($upload['success'])){
      $data['foto'] = $upload['path'];
    }
    $this->db->insert('tb_tamu', $data);
    return array('success' => true);
  }

  public function edit($id){
    $upload = $this->upload_foto('edit_foto');
    if(empty($upload['skipped']) && empty($upload['success'])){
      return array('success' => false, 'error' => $upload['error']);
    }

    $username = trim((string)$this->input->post('edit_username'));
    $password = (string)$this->input->post('edit_password');

    if($username !== '' && $this->username_exists($username, $id)){
      return array('success' => false, 'error' => 'Username sudah dipakai tamu lain.');
    }

    $data = array(
      "nama"          => $this->input->post('edit_nama'),
      "jenis_kelamin" => $this->input->post('edit_jeniskelamin'),
      "alamat"        => $this->input->post('edit_alamat'),
      "username"      => $username !== '' ? $username : null,
      "waktu"         => $this->input->post('edit_waktu')
    );
    if($password !== ''){
      $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }
    if(!empty($upload['success'])){
      $old = $this->db->get_where('tb_tamu', array('id_tamu' => $id))->row();
      if($old && !empty($old->foto) && file_exists(FCPATH . $old->foto)){
        @unlink(FCPATH . $old->foto);
      }
      $data['foto'] = $upload['path'];
    }
    $this->db->where('id_tamu', $id);
    $this->db->update('tb_tamu', $data);
    return array('success' => true);
  }

  public function delete($id){
    $old = $this->db->get_where('tb_tamu', array('id_tamu' => $id))->row();
    if($old && !empty($old->foto) && file_exists(FCPATH . $old->foto)){
      @unlink(FCPATH . $old->foto);
    }
    $this->db->where('id_tamu', $id);
    $this->db->delete('tb_tamu');
  }

  private function username_exists($username, $exclude_id = null){
    $this->db->where('username', $username);
    if($exclude_id !== null){
      $this->db->where('id_tamu !=', $exclude_id);
    }
    return $this->db->count_all_results('tb_tamu') > 0;
  }

  public function cek_login_tamu($username, $password){
    $row = $this->db->get_where('tb_tamu', array('username' => $username))->row();
    if(!$row || empty($row->password)){
      return false;
    }
    if(password_verify($password, $row->password)){
      return $row;
    }
    return false;
  }

  public function mark_kehadiran($id_tamu){
    $this->db->where('id_tamu', $id_tamu);
    $this->db->update('tb_tamu', array('kehadiran' => date('Y-m-d H:i:s')));
  }

  public function get_by_id($id_tamu){
    return $this->db->get_where('tb_tamu', array('id_tamu' => $id_tamu))->row();
  }
}
