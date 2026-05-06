<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Beranda extends CI_Controller {
  public function __construct(){
    parent::__construct();
    $this->load->model('Mtamu');
    if($this->session->userdata('status') !== 'login'){
      redirect('login');
      return;
    }
  }
  public function index(){
    date_default_timezone_set('Asia/Bangkok');
    $this->load->view('beranda');
  }
  public function tampil_tamu(){
    $data = $this->Mtamu->view();
    echo json_encode($data);
  }

  public function jumlah_tamu(){
    $data = $this->Mtamu->jml_tamu();
    echo json_encode($data);
  }
  public function simpan(){
    if(!$this->Mtamu->validation("save")){
      echo json_encode(array(
        'status' => 'gagal',
        'error'  => strip_tags(validation_errors())
      ));
      return;
    }
    $result = $this->Mtamu->save();
    if(!empty($result['success'])){
      echo json_encode(array('status' => 'sukses'));
    } else {
      echo json_encode(array(
        'status' => 'gagal',
        'error'  => isset($result['error']) ? $result['error'] : 'Gagal menyimpan data.'
      ));
    }
  }
  public function ubah($id){
    if(!$this->Mtamu->validation("update")){
      echo json_encode(array(
        'status' => 'gagal',
        'error'  => strip_tags(validation_errors())
      ));
      return;
    }
    $result = $this->Mtamu->edit($id);
    if(!empty($result['success'])){
      echo json_encode(array('status' => 'sukses'));
    } else {
      echo json_encode(array(
        'status' => 'gagal',
        'error'  => isset($result['error']) ? $result['error'] : 'Gagal mengubah data.'
      ));
    }
  }
  public function hapus($id){
    $this->Mtamu->delete($id);
    echo json_encode(array('status' => 'sukses'));
  }
  public function date(){
    date_default_timezone_set('Asia/Bangkok');
    echo json_encode(date('Y-m-d H:i:s'));
  }
}
