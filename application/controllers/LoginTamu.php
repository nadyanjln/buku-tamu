<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginTamu extends CI_Controller {

  public function __construct(){
    parent::__construct();
    $this->load->model('Mtamu');
    date_default_timezone_set('Asia/Bangkok');
  }

  public function index(){
    $status = $this->session->userdata('status');
    if($status === 'tamu'){
      redirect('logintamu/kehadiran');
    }
    $this->load->view('login_tamu');
  }

  public function aksi_login(){
    $username = trim((string)$this->input->post('username'));
    $password = (string)$this->input->post('password');

    if($username === '' || $password === ''){
      redirect('logintamu?pesan=kosong');
      return;
    }

    $tamu = $this->Mtamu->cek_login_tamu($username, $password);
    if(!$tamu){
      redirect('logintamu?pesan=gagal');
      return;
    }

    $this->Mtamu->mark_kehadiran($tamu->id_tamu);
    $this->session->sess_regenerate(TRUE);

    $this->session->set_userdata(array(
      'tamu_id' => $tamu->id_tamu,
      'nama'    => $tamu->nama,
      'status'  => 'tamu'
    ));

    redirect('logintamu/kehadiran');
  }

  public function kehadiran(){
    if($this->session->userdata('status') !== 'tamu'){
      redirect('logintamu');
      return;
    }
    $tamu = $this->Mtamu->get_by_id($this->session->userdata('tamu_id'));
    $data = array('tamu' => $tamu);
    $this->load->view('kehadiran', $data);
  }

  public function logout(){
    $this->session->sess_destroy();
    redirect('logintamu');
  }
}
